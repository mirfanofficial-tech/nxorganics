<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CouponResource\Pages;
use App\Models\Coupon;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;

class CouponResource extends Resource
{
    protected static ?string $model = Coupon::class;
    protected static ?string $navigationIcon = null;
    protected static ?string $navigationGroup = 'Sales';
    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Grid::make(['default' => 1, 'lg' => 3])->schema([
                Forms\Components\Group::make()->columnSpan(['lg' => 2])->schema([
                    Forms\Components\Section::make('Discount')->icon('heroicon-o-ticket')->columns(2)->schema([
                        Forms\Components\TextInput::make('code')->required()->maxLength(40)->unique(ignoreRecord: true)->columnSpanFull()
                            ->extraInputAttributes(['style' => 'text-transform:uppercase;font-weight:700;letter-spacing:.08em'])
                            ->dehydrateStateUsing(fn ($state) => strtoupper(trim((string) $state)))->helperText('Customers type this at checkout (not case-sensitive).'),
                        Forms\Components\Select::make('type')->options(['fixed' => 'Fixed amount (Rs)', 'percent' => 'Percentage (%)'])->default('fixed')->required()->live()->native(false)->selectablePlaceholder(false),
                        Forms\Components\TextInput::make('value')->numeric()->required()->minValue(0.01)
                            ->maxValue(fn (Forms\Get $get) => $get('type') === 'percent' ? 100 : null)
                            ->prefix(fn (Forms\Get $get) => $get('type') === 'percent' ? '%' : 'Rs'),
                        Forms\Components\TextInput::make('min_order_amount')->numeric()->prefix('Rs')->helperText('Optional minimum subtotal.')->columnSpanFull(),
                    ]),
                    Forms\Components\Section::make('Limits')->icon('heroicon-o-adjustments-horizontal')->columns(2)->schema([
                        Forms\Components\TextInput::make('max_uses')->integer()->minValue(1)->helperText('Empty = unlimited.'),
                        Forms\Components\TextInput::make('max_uses_per_phone')->integer()->minValue(1)->label('Max uses per phone number')->helperText('Empty = unlimited. Compared by the last 10 digits; cancelled orders do not count.'),
                        Forms\Components\DatePicker::make('starts_at')->helperText('Empty = valid immediately.'),
                        Forms\Components\DatePicker::make('expires_at')->helperText('Empty = never expires.'),
                    ]),
                ]),
                Forms\Components\Group::make()->columnSpan(['lg' => 1])->schema([
                    Forms\Components\Section::make('Status')->icon('heroicon-o-eye')->schema([
                        Forms\Components\Toggle::make('is_active')->label('Enabled')->default(true),
                        Forms\Components\TextInput::make('used_count')->label('Times used')->integer()->default(0)->disabled()->dehydrated(false),
                    ]),
                ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('code')->searchable()->sortable()->weight('bold')->copyable()->icon('heroicon-m-ticket'),
            TextColumn::make('type')->badge(),
            TextColumn::make('value')->formatStateUsing(fn ($state, $record) => $record->type === 'percent' ? rtrim(rtrim((string) $state, '0'), '.').'%' : 'Rs '.number_format((float) $state))->sortable(),
            TextColumn::make('min_order_amount')->money('PKR')->sortable()->toggleable(isToggledHiddenByDefault: true),
            TextColumn::make('used_count')->label('Used')->formatStateUsing(fn ($state, $record) => $state.($record->max_uses ? ' / '.$record->max_uses : ''))->sortable(),
            TextColumn::make('max_uses_per_phone')->label('Per phone')->placeholder('∞'),
            TextColumn::make('expires_at')->date()->placeholder('Never')->sortable(),
            TextColumn::make('status')->badge()->state(function ($record) {
                if (!$record->is_active) return 'Disabled';
                if ($record->starts_at && $record->starts_at->isFuture()) return 'Scheduled';
                if ($record->expires_at && $record->expires_at->endOfDay()->isPast()) return 'Expired';
                if ($record->max_uses !== null && $record->used_count >= $record->max_uses) return 'Used up';
                return 'Active';
            })->color(fn (string $state) => match ($state) { 'Active' => 'success', 'Scheduled' => 'info', 'Disabled' => 'gray', default => 'danger' }),
            ToggleColumn::make('is_active')->label('Enabled'),
            TextColumn::make('created_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
        ])->filters([Tables\Filters\TernaryFilter::make('is_active')->label('Enabled'), Tables\Filters\SelectFilter::make('type')->options(['fixed' => 'Fixed', 'percent' => 'Percentage'])])->defaultSort('created_at', 'desc')->striped()
          ->recordUrl(fn ($record) => static::getUrl('edit', ['record' => $record]))
          ->actions([
            Tables\Actions\ActionGroup::make([
              Tables\Actions\ReplicateAction::make()->label('Duplicate')->excludeAttributes(['used_count', 'code'])
                  ->beforeReplicaSaved(function ($replica) { $replica->code = $replica->code . '-' . strtoupper(\Illuminate\Support\Str::random(3)); $replica->is_active = false; $replica->used_count = 0; })
                  ->successRedirectUrl(fn ($replica) => static::getUrl('edit', ['record' => $replica])),
              Tables\Actions\EditAction::make(),
              Tables\Actions\DeleteAction::make(),
            ]),
          ])
          ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])])
          ->emptyStateHeading('No coupons yet')->emptyStateDescription('Create a code customers can use at checkout.');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCoupons::route('/'),
            'create' => Pages\CreateCoupon::route('/create'),
            'edit' => Pages\EditCoupon::route('/{record}/edit'),
        ];
    }
}