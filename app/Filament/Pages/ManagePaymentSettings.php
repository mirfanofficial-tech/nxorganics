<?php
namespace App\Filament\Pages;

use App\Support\Payments\EasypaisaGateway;
use App\Support\Payments\JazzCashGateway;
use App\Support\Payments\PaymentConfig;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\HtmlString;

class ManagePaymentSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = null;
    protected static ?string $navigationGroup = 'Settings';
    protected static ?int $navigationSort = 3;
    protected static ?string $navigationLabel = 'Payment Settings';
    protected static ?string $title = 'Payment Settings';
    protected static string $view = 'filament.pages.manage-settings';

    public ?array $data = [];

    private const PUBLIC = [
        'jazzcash' => ['mode', 'merchant_id'],
        'easypaisa' => ['mode', 'store_id'],
        'card' => ['provider'],
        'manual' => ['account_details', 'instructions'],
        'cod' => [],
    ];

    public function getSubheading(): ?string
    {
        return 'A method appears at checkout only when it is switched on, fully filled in and has passed a test payment.';
    }

    public function mount(): void
    {
        $state = [];
        foreach (PaymentConfig::METHODS as $m) {
            $c = PaymentConfig::get($m);
            $state[$m.'_enabled'] = $c['enabled'];
            foreach (array_merge(['label', 'description'], self::PUBLIC[$m]) as $f) $state[$m.'_'.$f] = $c[$f] ?? null;
            foreach (PaymentConfig::SECRETS[$m] ?? [] as $f) $state[$m.'_'.$f] = '';
        }
        $this->form->fill($state);
    }

    private function badge(string $m): HtmlString
    {
        $s = PaymentConfig::status($m);
        $raw = PaymentConfig::raw($m);
        [$bg, $fg, $txt] = match ($s) {
            'verified' => ['#e6f6ec', '#0B6B36', 'Verified - live on checkout'],
            'untested' => ['#fff4e0', '#8a5a00', 'Saved but NOT tested - hidden from customers'],
            'incomplete' => ['#fdecea', '#B42318', 'Missing details - hidden from customers'],
            default => ['#eef0ee', '#5f6f63', 'Switched off'],
        };
        if ($s === 'verified' && PaymentConfig::isOnline($m) && PaymentConfig::mode($m) === 'sandbox') $txt = 'Verified in SANDBOX - shown only to you (signed-in admin), not to customers';
        $h = '<span style="display:inline-block;padding:4px 12px;border-radius:99px;font-weight:600;font-size:.82rem;background:'.$bg.';color:'.$fg.'">'.e($txt).'</span>';
        if (!empty($raw['verified_at']) && PaymentConfig::isVerified($m) && PaymentConfig::isOnline($m)) $h .= ' <span style="font-size:.8rem;color:#5f6f63">tested '.e($raw['verified_at']).'</span>';
        if (!empty($raw['last_error']) && !PaymentConfig::isVerified($m)) $h .= '<div style="margin-top:6px;font-size:.82rem;color:#B42318">Last test failed: '.e($raw['last_error']).'</div>';
        return new HtmlString($h);
    }

    private function actions(string $m): Forms\Components\Actions
    {
        return Forms\Components\Actions::make([
            Forms\Components\Actions\Action::make('check_'.$m)->label('1. Check settings')->icon('heroicon-o-check-circle')->color('gray')
                ->action(function () use ($m) {
                    if (!PaymentConfig::complete($m)) return Notification::make()->title('Fill in and Save all the fields first')->warning()->send();
                    $g = PaymentConfig::gateway($m);
                    [$ok, $msg] = $g === 'jazzcash' ? JazzCashGateway::check(PaymentConfig::credentials($g)) : EasypaisaGateway::check(PaymentConfig::credentials($g));
                    Notification::make()->title($ok ? 'Settings look good' : 'Problem found')->body($msg)->{$ok ? 'success' : 'danger'}()->persistent()->send();
                }),
            Forms\Components\Actions\Action::make('test_'.$m)->label('2. Run Rs. 10 test payment')->icon('heroicon-o-banknotes')->color('success')
                ->requiresConfirmation()->modalHeading('Run a test payment')
                ->modalDescription('You will be taken to the gateway to pay Rs. 10 (sandbox: use the gateway\'s test account). Save your settings first - the test uses the SAVED values.')
                ->action(function () use ($m) {
                    if (!PaymentConfig::complete($m)) return Notification::make()->title('Fill in and Save all the fields first')->warning()->send();
                    return redirect()->route('payment.test', $m);
                }),
        ])->columnSpanFull();
    }

    public function form(Form $form): Form
    {
        $T = Forms\Components\TextInput::class;
        $common = fn (string $m) => [
            Forms\Components\Placeholder::make($m.'_status')->label('Status')->content(fn () => $this->badge($m))->columnSpanFull(),
            Forms\Components\Toggle::make($m.'_enabled')->label('Show this method at checkout')->onColor('success')->columnSpanFull(),
            $T::make($m.'_label')->label('Name shown to customers')->maxLength(60),
            $T::make($m.'_description')->label('Short description')->maxLength(160),
        ];
        $mode = fn (string $m) => Forms\Components\Select::make($m.'_mode')->label('Mode')->native(false)->selectablePlaceholder(false)
            ->options(['sandbox' => 'Sandbox (testing - no real money)', 'live' => 'Live (real payments)'])
            ->helperText('Changing the mode or any key removes the "verified" mark until you test again.');
        $urls = fn (string $g) => Forms\Components\Placeholder::make($g.'_urls')->label('Return URL to register with '.($g === 'jazzcash' ? 'JazzCash' : 'Easypaisa'))->columnSpanFull()
            ->content(fn () => new HtmlString('<code>'.e(route('payment.return', $g)).'</code>'));

        return $form->schema([
            Forms\Components\Section::make('JazzCash')->icon('heroicon-o-device-phone-mobile')->description('Mobile account and card payments on JazzCash\'s hosted page.')->columns(2)->collapsible()->schema(array_merge($common('jazzcash'), [
                $mode('jazzcash'),
                $T::make('jazzcash_merchant_id')->label('Merchant ID'),
                $T::make('jazzcash_password')->label('Password')->password()->revealable()->autocomplete('new-password')
                    ->helperText(fn () => PaymentConfig::hasSecret('jazzcash', 'password') ? 'Saved. Leave blank to keep it.' : 'Stored encrypted.'),
                $T::make('jazzcash_salt')->label('Integrity Salt')->password()->revealable()->autocomplete('new-password')
                    ->helperText(fn () => PaymentConfig::hasSecret('jazzcash', 'salt') ? 'Saved. Leave blank to keep it.' : 'Stored encrypted.'),
                $urls('jazzcash'), $this->actions('jazzcash'),
            ])),
            Forms\Components\Section::make('Easypaisa')->icon('heroicon-o-wallet')->description('Easypaisa account payments on Easypaisa\'s hosted page.')->columns(2)->collapsible()->collapsed()->schema(array_merge($common('easypaisa'), [
                $mode('easypaisa'),
                $T::make('easypaisa_store_id')->label('Store ID'),
                $T::make('easypaisa_hash_key')->label('Hash Key')->password()->revealable()->autocomplete('new-password')
                    ->helperText(fn () => PaymentConfig::hasSecret('easypaisa', 'hash_key') ? 'Saved. Leave blank to keep it. (16 characters)' : 'Exactly 16 characters. Stored encrypted.'),
                $urls('easypaisa'), $this->actions('easypaisa'),
            ])),
            Forms\Components\Section::make('Credit / Debit Card')->icon('heroicon-o-credit-card')->description('Visa / Mastercard on the bank\'s secure page. Card details never touch your website.')->columns(2)->collapsible()->collapsed()->schema(array_merge($common('card'), [
                Forms\Components\Select::make('card_provider')->label('Process cards through')->native(false)->selectablePlaceholder(false)->columnSpanFull()
                    ->options(['jazzcash' => 'JazzCash (uses the JazzCash keys above)', 'easypaisa' => 'Easypaisa (uses the Easypaisa keys above)'])
                    ->helperText('Your merchant account must have card payments enabled by the provider. The mode and keys come from the provider\'s section.'),
                $this->actions('card'),
            ])),
            Forms\Components\Section::make('Bank / Wallet transfer (manual)')->icon('heroicon-o-building-library')->description('No gateway needed: the customer pays to your account and enters the transaction ID; you confirm it in Orders.')->columns(2)->collapsible()->collapsed()->schema(array_merge($common('manual'), [
                Forms\Components\Textarea::make('manual_account_details')->label('Your account details (shown to the customer)')->rows(4)->columnSpanFull()
                    ->placeholder("JazzCash: 0300-1234567 (Account title)\nEasypaisa: 0345-1234567\nBank: Meezan Bank, IBAN PK00 ..."),
                Forms\Components\Textarea::make('manual_instructions')->label('Instructions (optional)')->rows(2)->columnSpanFull()
                    ->placeholder('Send the exact order total, then enter the transaction ID below. We confirm payment within a few hours.'),
            ])),
            Forms\Components\Section::make('Cash on Delivery')->icon('heroicon-o-banknotes')->columns(2)->collapsible()->collapsed()->schema($common('cod')),
        ])->statePath('data');
    }

    public function save(): void
    {
        $state = $this->form->getState();
        foreach (PaymentConfig::METHODS as $m) {
            $public = ['enabled' => !empty($state[$m.'_enabled']), 'label' => $state[$m.'_label'] ?? '', 'description' => $state[$m.'_description'] ?? ''];
            foreach (self::PUBLIC[$m] as $f) $public[$f] = $state[$m.'_'.$f] ?? null;
            $secrets = [];
            foreach (PaymentConfig::SECRETS[$m] ?? [] as $f) $secrets[$f] = $state[$m.'_'.$f] ?? '';
            PaymentConfig::save($m, $public, $secrets);
            foreach (array_keys($secrets) as $f) $this->data[$m.'_'.$f] = '';
        }

        $warn = [];
        foreach (['jazzcash', 'easypaisa', 'card'] as $m) {
            if (PaymentConfig::get($m)['enabled'] && PaymentConfig::status($m) !== 'verified') $warn[] = PaymentConfig::label($m);
        }
        $n = Notification::make()->title('Payment settings saved')->success();
        if ($warn) $n->body(implode(', ', $warn).': switched on but not tested yet - run "Run Rs. 10 test payment" so customers can see it.');
        $n->send();
    }
}
