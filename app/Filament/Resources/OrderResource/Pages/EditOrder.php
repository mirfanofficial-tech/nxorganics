<?php
namespace App\Filament\Resources\OrderResource\Pages;

use App\Filament\Resources\OrderResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Livewire\Attributes\On;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    public function getTitle(): string|\Illuminate\Contracts\Support\Htmlable
    {
        return 'Order ' . $this->record->order_number;
    }

    public function getSubheading(): ?string
    {
        return ucfirst((string) $this->record->status) . ' · ' . $this->record->customer_name . ' · ' . $this->record->created_at?->format('d M Y, h:i A');
    }

    protected function getHeaderActions(): array
    {
        $set = function (array $data, string $msg) {
            $this->record->update($data);
            $this->refreshFormData(array_keys($data));
            \Filament\Notifications\Notification::make()->title($msg)->success()->send();
        };

        return [
            Actions\Action::make('confirm')->label('Confirm')->icon('heroicon-o-check')->color('primary')
                ->visible(fn () => $this->record->status === 'pending')
                ->action(fn () => $set(['status' => 'confirmed'], 'Order confirmed')),
            Actions\Action::make('ship')->label('Mark shipped')->icon('heroicon-o-truck')->color('info')
                ->visible(fn () => in_array($this->record->status, ['confirmed', 'packed']))
                ->action(fn () => $set(['status' => 'shipped'], 'Order marked shipped')),
            Actions\Action::make('deliver')->label('Delivered & paid')->icon('heroicon-o-check-badge')->color('success')
                ->visible(fn () => $this->record->status === 'shipped')
                ->action(fn () => $set(['status' => 'delivered', 'payment_status' => 'paid'], 'Order delivered')),
            Actions\Action::make('cancel')->label('Cancel order')->icon('heroicon-o-x-circle')->color('danger')->requiresConfirmation()
                ->modalDescription('Cancelling returns the stock and the coupon use.')
                ->visible(fn () => !in_array($this->record->status, ['cancelled', 'delivered']))
                ->action(fn () => $set(['status' => 'cancelled'], 'Order cancelled')),
            Actions\Action::make('whatsapp')->label('WhatsApp')->icon('heroicon-o-chat-bubble-left-right')->color('gray')
                ->url(fn () => 'https://wa.me/92' . ltrim(substr(preg_replace('/\D+/', '', (string) $this->record->customer_phone), -10), '0') . '?text=' . rawurlencode('Hi ' . $this->record->customer_name . ', regarding your order ' . $this->record->order_number), true),
            Actions\DeleteAction::make()->modalDescription('Deleting an open order returns its stock and coupon use. This cannot be undone.'),
        ];
    }

    /** Items were added/changed/removed in the relation manager: reload the totals shown above. */
    #[On('order-items-changed')]
    public function refreshTotals(): void
    {
        $this->record->refresh();
        $this->refreshFormData(['subtotal', 'total']);
    }
}
