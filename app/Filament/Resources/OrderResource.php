<?php
namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Models\Order;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;
    protected static ?string $navigationIcon = null;
    protected static ?string $navigationGroup = 'Sales';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        $itemsSchema = [
            Forms\Components\Hidden::make('bundle_id'),
            Forms\Components\Select::make('product_id')->label('Product')->required(fn (Forms\Get $get) => !$get('bundle_id'))->disabled(fn (Forms\Get $get) => (bool) $get('bundle_id'))->dehydrated(fn (Forms\Get $get) => !$get('bundle_id'))->placeholder(fn (Forms\Get $get) => $get('bundle_id') ? 'Bundle (see name)' : 'Select a product')->searchable()->preload()
                ->options(fn () => \App\Models\Product::where('is_active', true)->orderBy('name')->pluck('name', 'id'))
                ->live()->afterStateUpdated(function ($state, Forms\Set $set) {
                    $p = \App\Models\Product::find($state);
                    if ($p) { $set('price', (float) $p->display_price); $set('product_name', $p->name); }
                }),
            Forms\Components\TextInput::make('quantity')->numeric()->integer()->minValue(1)->default(1)->required(),
            Forms\Components\TextInput::make('price')->label('Unit price')->numeric()->prefix('Rs')->minValue(0)->required(),
            Forms\Components\Hidden::make('product_name'),
        ];

        return $form->schema([
            Forms\Components\Grid::make(['default' => 1, 'lg' => 3])->schema([
                // ── Left: what & who ─────────────────────────────
                Forms\Components\Group::make()->columnSpan(['lg' => 2])->schema([
                    Forms\Components\Section::make('Items')->icon('heroicon-o-shopping-bag')->visibleOn('create')->schema([
                        Forms\Components\Repeater::make('items')->relationship()->minItems(1)->required()->columns(3)->addActionLabel('Add item')->hiddenLabel()->schema($itemsSchema),
                    ]),
                    Forms\Components\Section::make('Customer & delivery')->icon('heroicon-o-user')->columns(2)->schema([
                        Forms\Components\TextInput::make('customer_name')->required()->prefixIcon('heroicon-o-user'),
                        Forms\Components\TextInput::make('customer_phone')->required()->tel()->prefixIcon('heroicon-o-phone'),
                        Forms\Components\TextInput::make('customer_email')->email()->prefixIcon('heroicon-o-envelope'),
                        Forms\Components\TextInput::make('city')->prefixIcon('heroicon-o-map-pin'),
                        Forms\Components\Textarea::make('shipping_address')->required()->rows(2)->columnSpanFull(),
                        Forms\Components\Textarea::make('notes')->label('Customer notes')->disabled()->rows(2)->columnSpanFull()
                            ->visible(fn (?Order $record) => filled($record?->notes)),
                    ]),
                    Forms\Components\Section::make('Amounts')->icon('heroicon-o-banknotes')
                        ->description('Subtotal comes from the items. The total is subtotal − discount + shipping unless you set it manually.')->columns(2)->schema([
                        Forms\Components\TextInput::make('shipping_cost')->numeric()->prefix('Rs')->minValue(0)->default(0),
                        Forms\Components\TextInput::make('discount')->numeric()->prefix('Rs')->minValue(0)->default(0)
                            ->helperText('Manual discount. Changing it does not change the coupon usage count.'),
                        Forms\Components\Toggle::make('total_manual')->label('Set total manually')->live()->columnSpanFull()
                            ->helperText('On: the total below is kept exactly as typed, even when items change. Off: it is recalculated automatically.'),
                        Forms\Components\TextInput::make('total')->numeric()->prefix('Rs')->minValue(0)->columnSpanFull()
                            ->disabled(fn (Forms\Get $get) => !$get('total_manual'))->dehydrated(fn (Forms\Get $get) => (bool) $get('total_manual'))
                            ->required(fn (Forms\Get $get) => (bool) $get('total_manual'))
                            ->placeholder('Calculated automatically')
                            ->helperText(fn (Forms\Get $get, ?Order $record) => $get('total_manual') ? null : 'Automatic: '.($record ? 'Rs '.number_format((float) $record->subtotal - (float) $get('discount') + (float) $get('shipping_cost'), 2) : 'computed from items on save')),
                    ]),
                ]),
                // ── Right: summary & status ──────────────────────
                Forms\Components\Group::make()->columnSpan(['lg' => 1])->schema([
                    Forms\Components\Section::make('Summary')->icon('heroicon-o-receipt-percent')->visibleOn('edit')->schema([
                        Forms\Components\Placeholder::make('summary')->hiddenLabel()->content(function (?Order $record) {
                            if (!$record) return '';
                            $row = fn ($l, $v, $strong = false) => '<div style="display:flex;justify-content:space-between;gap:12px;padding:6px 0;'.($strong ? 'border-top:1px solid #e5ece8;margin-top:6px;padding-top:12px;font-weight:800;font-size:1.15rem;color:#0B8A44' : 'color:#4b5b53').'"><span>'.$l.'</span><span>'.$v.'</span></div>';
                            $units = (int) $record->items()->sum('quantity');
                            $html = $row('Items', $units.' unit'.($units === 1 ? '' : 's').' · '.$record->items()->count().' line'.($record->items()->count() === 1 ? '' : 's'))
                                .$row('Subtotal', 'Rs '.number_format((float) $record->subtotal, 2));
                            if ((float) $record->discount > 0) $html .= $row('Discount'.($record->coupon_code ? ' ('.e($record->coupon_code).')' : ''), '− Rs '.number_format((float) $record->discount, 2));
                            elseif ($record->coupon_code) $html .= $row('Coupon', e($record->coupon_code));
                            $html .= $row('Shipping', (float) $record->shipping_cost > 0 ? 'Rs '.number_format((float) $record->shipping_cost, 2) : 'Free');
                            $html .= $row('Total'.($record->total_manual ? ' (manual)' : ''), 'Rs '.number_format((float) $record->total, 2), true);
                            return new \Illuminate\Support\HtmlString($html.'<div style="margin-top:10px;font-size:.78rem;color:#7a8a82">Placed '.$record->created_at?->format('d M Y, h:i A').' · '.$record->created_at?->diffForHumans().'</div>');
                        }),
                    ]),
                    Forms\Components\Section::make('Status')->icon('heroicon-o-flag')->schema([
                        Forms\Components\Select::make('status')->options([
                            'pending'=>'Pending','confirmed'=>'Confirmed','packed'=>'Packed','shipped'=>'Shipped','delivered'=>'Delivered','cancelled'=>'Cancelled'
                        ])->default('pending')->required()->native(false)->selectablePlaceholder(false)->helperText('Cancelling restores stock and the coupon use.'),
                        Forms\Components\Select::make('payment_method')->options(['cod'=>'Cash on Delivery','jazzcash'=>'JazzCash','easypaisa'=>'Easypaisa','card'=>'Credit / Debit Card','manual'=>'Bank / Wallet Transfer','bank'=>'Bank Transfer (legacy)'])->default('cod')->native(false)->selectablePlaceholder(false),
                        Forms\Components\Select::make('payment_status')->options(['pending'=>'Pending','paid'=>'Paid','failed'=>'Failed'])->default('pending')->native(false)->selectablePlaceholder(false)
                            ->live()->afterStateUpdated(fn ($state, Forms\Set $set) => $set('paid_at', $state === 'paid' ? now() : null)),
                        Forms\Components\Placeholder::make('pay_info')->label('Payment details')->visible(fn (?Order $record) => $record && ($record->payment_reference || $record->payment_meta))
                            ->content(function (?Order $record) {
                                $m = $record?->payment_meta ?? [];
                                $h = [];
                                if ($record?->payment_reference) $h[] = 'Gateway ref: <b>'.e($record->payment_reference).'</b>';
                                if (!empty($m['customer_txn_id'])) $h[] = 'Customer transaction ID: <b>'.e($m['customer_txn_id']).'</b>';
                                if ($record?->paid_at) $h[] = 'Paid at: '.$record->paid_at->format('d M Y, h:i A');
                                if (!empty($m['verify_in_portal'])) $h[] = '<span style="color:#B42318">Easypaisa result is unsigned - confirm in the Easypaisa portal.</span>';
                                if (!empty($m['message']) && ($record?->payment_status !== 'paid')) $h[] = 'Gateway said: '.e($m['message']);
                                return new \Illuminate\Support\HtmlString(implode('<br>', $h));
                            }),
                        Forms\Components\Hidden::make('paid_at'),
                    ]),
                    Forms\Components\Section::make('Internal notes')->icon('heroicon-o-lock-closed')->collapsible()->schema([
                        Forms\Components\Textarea::make('admin_notes')->label('Private — never shown to the customer')->rows(4),
                    ]),
                ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        $statusColor = fn (string $state): string => match ($state) {
            'pending' => 'warning', 'confirmed' => 'primary', 'packed', 'shipped' => 'info', 'delivered' => 'success', 'cancelled' => 'danger', default => 'gray',
        };
        $statuses = ['pending' => 'Pending', 'confirmed' => 'Confirmed', 'packed' => 'Packed', 'shipped' => 'Shipped', 'delivered' => 'Delivered', 'cancelled' => 'Cancelled'];

        return $table->columns([
            Tables\Columns\TextColumn::make('order_number')->label('Order')->searchable()->sortable()->weight('bold')->copyable()
                ->description(fn (Order $r) => $r->created_at?->format('d M Y, h:i A')),
            Tables\Columns\TextColumn::make('customer_name')->label('Customer')->searchable()->weight('medium')
                ->description(fn (Order $r) => trim($r->customer_phone . ($r->city ? ' · ' . $r->city : ''))),
            Tables\Columns\TextColumn::make('customer_phone')->label('Phone')->searchable()->toggleable(isToggledHiddenByDefault: true),
            Tables\Columns\TextColumn::make('city')->searchable()->toggleable(isToggledHiddenByDefault: true),
            Tables\Columns\TextColumn::make('items_count')->counts('items')->label('Items')->badge()->color('gray')->alignCenter(),
            Tables\Columns\TextColumn::make('discount')->placeholder('—')->formatStateUsing(fn ($state) => (float) $state > 0 ? '- Rs ' . number_format((float) $state) : '—')->toggleable(isToggledHiddenByDefault: true),
            Tables\Columns\TextColumn::make('coupon_code')->label('Coupon')->badge()->color('success')->icon('heroicon-m-ticket')->placeholder('—')->searchable()->toggleable(),
            Tables\Columns\TextColumn::make('total')->money('PKR')->sortable()->weight('bold')->alignEnd()
                ->description(fn (Order $r) => $r->total_manual ? 'manual total' : null),
            Tables\Columns\TextColumn::make('payment_method')->label('Payment')->badge()->color('gray')
                ->formatStateUsing(fn ($state) => $state === 'cod' ? 'COD' : \App\Support\Payments\PaymentConfig::label($state))->toggleable(),
            Tables\Columns\TextColumn::make('payment_status')->label('Paid?')->badge()
                ->color(fn (?string $state) => match ($state) { 'paid' => 'success', 'failed' => 'danger', default => 'gray' })
                ->formatStateUsing(fn ($state) => ucfirst((string) $state))->toggleable(),
            Tables\Columns\TextColumn::make('status')->badge()->color($statusColor)->formatStateUsing(fn ($state) => ucfirst((string) $state))->sortable(),
            Tables\Columns\TextColumn::make('created_at')->label('Placed')->since()->sortable()->toggleable(isToggledHiddenByDefault: true),
        ])->defaultSort('created_at', 'desc')
          ->striped()
          ->poll('60s')
          ->searchPlaceholder('Search order #, name, phone, coupon…')
          ->recordUrl(fn (Order $r) => static::getUrl('edit', ['record' => $r]))
          ->filters([
              Tables\Filters\SelectFilter::make('status')->options($statuses)->multiple(),
              Tables\Filters\SelectFilter::make('payment_method')->label('Payment method')->options(['cod'=>'Cash on Delivery','jazzcash'=>'JazzCash','easypaisa'=>'Easypaisa','card'=>'Card','manual'=>'Bank / Wallet transfer']),
              Tables\Filters\SelectFilter::make('payment_status')->label('Payment status')->options(['pending' => 'Pending', 'paid' => 'Paid', 'failed' => 'Failed']),
              Tables\Filters\TernaryFilter::make('has_coupon')->label('Used a coupon')->queries(
                  true: fn ($query) => $query->whereNotNull('coupon_code')->where('coupon_code', '!=', ''),
                  false: fn ($query) => $query->where(fn ($w) => $w->whereNull('coupon_code')->orWhere('coupon_code', '')),
                  blank: fn ($query) => $query,
              ),
              Tables\Filters\Filter::make('placed')->form([
                  Forms\Components\DatePicker::make('from')->label('Placed from'),
                  Forms\Components\DatePicker::make('until')->label('Placed until'),
              ])->query(fn ($query, array $data) => $query
                  ->when($data['from'] ?? null, fn ($q, $v) => $q->whereDate('created_at', '>=', $v))
                  ->when($data['until'] ?? null, fn ($q, $v) => $q->whereDate('created_at', '<=', $v))),
          ])
          ->actions([
              Tables\Actions\ActionGroup::make([
                  Tables\Actions\Action::make('mark_paid')->label('Mark as paid')->icon('heroicon-o-banknotes')->color('success')
                      ->visible(fn (Order $r) => $r->payment_status !== 'paid' && $r->status !== 'cancelled')
                      ->action(fn (Order $r) => $r->forceFill(['payment_status' => 'paid', 'paid_at' => now()])->saveQuietly()),
                  Tables\Actions\Action::make('confirm')->label('Mark confirmed')->icon('heroicon-o-check')->visible(fn (Order $r) => $r->status === 'pending')
                      ->action(fn (Order $r) => $r->update(['status' => 'confirmed'])),
                  Tables\Actions\Action::make('ship')->label('Mark shipped')->icon('heroicon-o-truck')->visible(fn (Order $r) => in_array($r->status, ['confirmed', 'packed']))
                      ->action(fn (Order $r) => $r->update(['status' => 'shipped'])),
                  Tables\Actions\Action::make('deliver')->label('Mark delivered & paid')->icon('heroicon-o-check-badge')->visible(fn (Order $r) => $r->status === 'shipped')
                      ->action(fn (Order $r) => $r->update(['status' => 'delivered', 'payment_status' => 'paid'])),
                  Tables\Actions\Action::make('cancel')->label('Cancel order')->icon('heroicon-o-x-circle')->color('danger')->requiresConfirmation()
                      ->modalDescription('Cancelling returns the stock and the coupon use.')
                      ->visible(fn (Order $r) => !in_array($r->status, ['cancelled', 'delivered']))
                      ->action(fn (Order $r) => $r->update(['status' => 'cancelled'])),
                  Tables\Actions\EditAction::make()->label('Open'),
                  Tables\Actions\DeleteAction::make()->modalDescription('Deleting an open order returns its stock and coupon use. This cannot be undone.'),
              ]),
          ])
          ->bulkActions([
              Tables\Actions\BulkActionGroup::make([
                  Tables\Actions\BulkAction::make('bulk_confirm')->label('Mark confirmed')->icon('heroicon-o-check')->deselectRecordsAfterCompletion()
                      ->action(fn ($records) => $records->each(fn (Order $r) => $r->status === 'pending' ? $r->update(['status' => 'confirmed']) : null)),
                  Tables\Actions\BulkAction::make('bulk_ship')->label('Mark shipped')->icon('heroicon-o-truck')->deselectRecordsAfterCompletion()
                      ->action(fn ($records) => $records->each(fn (Order $r) => in_array($r->status, ['confirmed', 'packed']) ? $r->update(['status' => 'shipped']) : null)),
                  Tables\Actions\DeleteBulkAction::make(),
              ]),
          ])
          ->emptyStateHeading('No orders found')
          ->emptyStateDescription('Orders placed on the storefront appear here.');
    }

    public static function getRelations(): array
    {
        return [OrderResource\RelationManagers\ItemsRelationManager::class];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}
