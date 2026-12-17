<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CustomerResource\Pages;
use App\Models\Customer;
use App\Models\Order;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CustomerResource extends Resource
{
    protected static ?string $model = Customer::class;
    protected static ?string $navigationIcon = null;
    protected static ?string $navigationGroup = 'Sales';
    protected static ?int $navigationSort = 2;

    /** Orders placed with this customer's phone number (any format), cancelled ones excluded from "spent". */
    protected static function ordersFor(Customer $c)
    {
        $key = Order::phoneKey($c->phone);
        return $key === '' ? Order::whereRaw('1 = 0') : Order::where('phone_key', $key);
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Grid::make(['default' => 1, 'lg' => 3])->schema([
                Forms\Components\Group::make()->columnSpan(['lg' => 2])->schema([
                    Forms\Components\Section::make('Contact details')->icon('heroicon-o-user')->columns(2)->schema([
                        Forms\Components\TextInput::make('name')->required()->prefixIcon('heroicon-o-user')->columnSpanFull(),
                        Forms\Components\TextInput::make('phone')->tel()->prefixIcon('heroicon-o-phone'),
                        Forms\Components\TextInput::make('email')->email()->unique(ignoreRecord: true)->prefixIcon('heroicon-o-envelope'),
                        Forms\Components\Textarea::make('address')->rows(3)->columnSpanFull(),
                    ]),
                ]),
                Forms\Components\Group::make()->columnSpan(['lg' => 1])->schema([
                    Forms\Components\Section::make('Order history')->icon('heroicon-o-receipt-percent')->visibleOn('edit')->schema([
                        Forms\Components\Placeholder::make('history')->hiddenLabel()->content(function (?Customer $record) {
                            if (!$record) return '';
                            $orders = static::ordersFor($record)->latest()->get();
                            if ($orders->isEmpty()) return new \Illuminate\Support\HtmlString('<span style="color:#7a8a82">No orders found for this phone number yet.</span>');
                            $spent = (float) $orders->where('status', '!=', 'cancelled')->sum('total');
                            $html = '<div style="display:flex;justify-content:space-between;padding:4px 0"><span style="color:#4b5b53">Orders</span><strong>' . $orders->count() . '</strong></div>'
                                . '<div style="display:flex;justify-content:space-between;padding:4px 0"><span style="color:#4b5b53">Total spent</span><strong style="color:#0B8A44">Rs ' . number_format($spent) . '</strong></div>'
                                . '<div style="border-top:1px solid #e5ece8;margin:8px 0"></div>';
                            foreach ($orders->take(5) as $o) {
                                $url = OrderResource::getUrl('edit', ['record' => $o]);
                                $html .= '<a href="' . e($url) . '" style="display:flex;justify-content:space-between;gap:8px;padding:5px 0;text-decoration:none;color:inherit"><span>' . e($o->order_number) . ' <small style="color:#7a8a82">' . e(ucfirst($o->status)) . '</small></span><span>Rs ' . number_format((float) $o->total) . '</span></a>';
                            }
                            return new \Illuminate\Support\HtmlString($html);
                        }),
                    ]),
                    Forms\Components\Section::make('Quick contact')->icon('heroicon-o-chat-bubble-left-right')->visibleOn('edit')->schema([
                        Forms\Components\Placeholder::make('contact_links')->hiddenLabel()->content(function (?Customer $record) {
                            if (!$record) return '';
                            $key = Order::phoneKey($record->phone);
                            $out = '';
                            if ($key !== '') {
                                $out .= '<a href="https://wa.me/92' . e($key) . '" target="_blank" style="color:#0B8A44;font-weight:600">WhatsApp ' . e($record->phone) . '</a><br>'
                                    . '<a href="tel:' . e($record->phone) . '" style="color:#0B8A44;font-weight:600">Call ' . e($record->phone) . '</a><br>';
                            }
                            if ($record->email) $out .= '<a href="mailto:' . e($record->email) . '" style="color:#0B8A44;font-weight:600">Email ' . e($record->email) . '</a>';
                            return new \Illuminate\Support\HtmlString($out ?: '<span style="color:#7a8a82">No contact details saved.</span>');
                        }),
                    ]),
                ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('name')->searchable()->sortable()->weight('bold')
                ->formatStateUsing(fn ($state) => $state)
                ->description(fn (Customer $r) => $r->email),
            Tables\Columns\TextColumn::make('phone')->searchable()->icon('heroicon-m-phone')->copyable()->placeholder('—'),
            Tables\Columns\TextColumn::make('orders')->label('Orders')->badge()->color('gray')->alignCenter()
                ->state(fn (Customer $r) => static::ordersFor($r)->count()),
            Tables\Columns\TextColumn::make('spent')->label('Total spent')->alignEnd()->weight('bold')
                ->state(fn (Customer $r) => 'Rs ' . number_format((float) static::ordersFor($r)->where('status', '!=', 'cancelled')->sum('total'))),
            Tables\Columns\TextColumn::make('address')->limit(40)->placeholder('—')->toggleable(),
            Tables\Columns\TextColumn::make('created_at')->label('Joined')->since()->sortable()->toggleable(),
        ])->defaultSort('created_at', 'desc')
          ->striped()
          ->searchPlaceholder('Search name, phone, email…')
          ->recordUrl(fn (Customer $r) => static::getUrl('edit', ['record' => $r]))
          ->filters([
              Tables\Filters\Filter::make('has_orders')->label('Has placed orders')->toggle()
                  ->query(fn ($query) => $query->whereRaw(
                      "EXISTS (SELECT 1 FROM orders WHERE orders.phone_key = RIGHT(REGEXP_REPLACE(customers.phone, '[^0-9]', ''), 10))"
                  )),
              Tables\Filters\Filter::make('has_email')->label('Has email')->toggle()
                  ->query(fn ($query) => $query->whereNotNull('email')->where('email', '!=', '')),
          ])
          ->actions([
              Tables\Actions\ActionGroup::make([
                  Tables\Actions\Action::make('whatsapp')->label('WhatsApp')->icon('heroicon-o-chat-bubble-left-right')
                      ->visible(fn (Customer $r) => Order::phoneKey($r->phone) !== '')
                      ->url(fn (Customer $r) => 'https://wa.me/92' . Order::phoneKey($r->phone), true),
                  Tables\Actions\Action::make('orders')->label('View orders')->icon('heroicon-o-receipt-percent')
                      ->url(fn (Customer $r) => OrderResource::getUrl('index') . '?tableSearch=' . urlencode(Order::phoneKey($r->phone))),
                  Tables\Actions\EditAction::make(),
                  Tables\Actions\DeleteAction::make(),
              ]),
          ])
          ->bulkActions([
              Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()]),
          ])
          ->emptyStateHeading('No customers yet')
          ->emptyStateDescription('Add customers manually; orders are matched to them by phone number.');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCustomers::route('/'),
            'create' => Pages\CreateCustomer::route('/create'),
            'edit' => Pages\EditCustomer::route('/{record}/edit'),
        ];
    }
}