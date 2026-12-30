<?php
namespace App\Filament\Pages;

use App\Models\Setting;
use App\Support\MailSettings;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;

class ManageEmailSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = null;
    protected static ?string $navigationGroup = 'Settings';
    protected static ?int $navigationSort = 2;
    protected static ?string $navigationLabel = 'Email Settings';
    protected static ?string $title = 'Email Settings';
    protected static string $view = 'filament.pages.manage-settings';

    public ?array $data = [];

    private const KEYS = ['mail_mailer', 'mail_host', 'mail_port', 'mail_encryption', 'mail_username', 'mail_from_address', 'mail_from_name',
        'mail_notify_customer', 'mail_notify_admin', 'admin_notify_email', 'mail_customer_subject', 'mail_customer_intro', 'mail_admin_subject', 'mail_footer_note',
        'mail_status_notify', 'mail_status_subject', 'mail_msg_confirmed', 'mail_msg_packed', 'mail_msg_shipped', 'mail_msg_delivered', 'mail_msg_cancelled'];

    public function mount(): void
    {
        $s = Setting::merged();
        $state = array_intersect_key($s, array_flip(self::KEYS));
        foreach (['mail_notify_customer', 'mail_notify_admin'] as $k) $state[$k] = ($state[$k] ?? 'yes') !== 'no';
        $state['mail_password'] = '';
        $this->form->fill($state);
    }

    public function getSubheading(): ?string
    {
        return 'Configure how the website sends email. Customers and the admin are emailed whenever an order is placed.';
    }

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\Action::make('test')->label('Send test email')->icon('heroicon-o-paper-airplane')->color('gray')
                ->form([Forms\Components\TextInput::make('to')->label('Send to')->email()->required()->default(fn () => auth()->user()?->email)])
                ->action(function (array $data) {
                    MailSettings::apply(Setting::merged());
                    try {
                        Mail::to($data['to'])->send(new \App\Mail\TestMail());
                        $m = config('mail.default');
                        $via = $m === 'smtp' ? 'SMTP '.config('mail.mailers.smtp.host').':'.config('mail.mailers.smtp.port').' ('.config('mail.mailers.smtp.scheme').')' : strtoupper($m);
                        $note = $m === 'log' ? ' NOTHING WAS SENT: the mailer is "log", it only wrote the email to storage/logs/laravel.log.' : ' Not arriving? Check the spam folder, and cPanel > Track Delivery for this address.';
                        Notification::make()->title('Handed to the mail server: '.$data['to'])->body('Sent via '.$via.' as '.config('mail.from.address').'.'.$note)->success()->persistent()->send();
                    } catch (\Throwable $e) {
                        Notification::make()->title('Email failed')->body(\Illuminate\Support\Str::limit($e->getMessage(), 300))->danger()->persistent()->send();
                    }
                }),
        ];
    }

    public function form(Form $form): Form
    {
        $T = Forms\Components\TextInput::class;
        $smtp = fn (Forms\Get $get) => $get('mail_mailer') === 'smtp';

        return $form->schema([
            Forms\Components\Section::make('Who gets an email on every order')->icon('heroicon-o-bell-alert')->columns(2)->schema([
                Forms\Components\Toggle::make('mail_notify_customer')->label('Email the customer (order confirmation)')->helperText('Sent only when the customer typed an email at checkout.'),
                Forms\Components\Toggle::make('mail_notify_admin')->label('Email the admin (new order alert)'),
                $T::make('admin_notify_email')->label('Admin email address(es)')->columnSpanFull()->prefixIcon('heroicon-o-envelope')
                    ->helperText('Where new-order alerts go. Separate several addresses with commas. Empty = the business email from General Settings.'),
            ]),
            Forms\Components\Section::make('Mail server')->description('How emails are sent from the website.')->icon('heroicon-o-server-stack')->columns(2)->schema([
                Forms\Components\Select::make('mail_mailer')->label('Send using')->native(false)->live()->columnSpanFull()->options([
                    'env' => 'Server default (.env file)',
                    'smtp' => 'SMTP server (recommended)',
                    'sendmail' => 'Server sendmail (cPanel default mail)',
                    'log' => 'Do not send (write to log only)',
                ])->helperText('For cPanel: create an email account (e.g. orders@yourdomain.com) and use SMTP with your mail server details.'),
                $T::make('mail_host')->label('SMTP host')->placeholder('mail.yourdomain.com')->visible($smtp)->required($smtp),
                $T::make('mail_port')->label('SMTP port')->numeric()->placeholder('587')->visible($smtp)->helperText('587 for TLS, 465 for SSL.'),
                Forms\Components\Select::make('mail_encryption')->label('Encryption')->native(false)->options(['tls' => 'TLS (port 587)', 'ssl' => 'SSL (port 465)', 'none' => 'None'])->visible($smtp),
                $T::make('mail_username')->label('SMTP username')->placeholder('orders@yourdomain.com')->autocomplete(false)->visible($smtp),
                $T::make('mail_password')->label('SMTP password')->password()->revealable()->autocomplete('new-password')->visible($smtp)
                    ->helperText(fn () => Setting::get('mail_password_enc') ? 'A password is saved. Leave blank to keep it, or type a new one.' : 'Stored encrypted.'),
            ]),
            Forms\Components\Section::make('Sender')->icon('heroicon-o-identification')->columns(2)->schema([
                $T::make('mail_from_address')->label('From email')->email()->placeholder('orders@yourdomain.com')->helperText('Use an address on your own domain so emails are not marked as spam. Empty = server default.'),
                $T::make('mail_from_name')->label('From name')->placeholder('NX Organics')->helperText('Empty = site name.'),
            ]),
            Forms\Components\Section::make('Order status update emails')->description('The customer is emailed when you change an order status in the admin (only if they gave an email).')->icon('heroicon-o-truck')->schema([
                Forms\Components\CheckboxList::make('mail_status_notify')->label('Send an email when the order becomes')->columns(3)->options([
                    'confirmed' => 'Confirmed', 'packed' => 'Packed', 'shipped' => 'Shipped', 'delivered' => 'Delivered', 'cancelled' => 'Cancelled', 'pending' => 'Pending (set back)',
                ]),
                $T::make('mail_status_subject')->label('Subject')->helperText('Also available: {status}'),
                Forms\Components\Textarea::make('mail_msg_confirmed')->label('Message - Confirmed')->rows(2),
                Forms\Components\Textarea::make('mail_msg_packed')->label('Message - Packed')->rows(2),
                Forms\Components\Textarea::make('mail_msg_shipped')->label('Message - Shipped')->rows(2),
                Forms\Components\Textarea::make('mail_msg_delivered')->label('Message - Delivered')->rows(2),
                Forms\Components\Textarea::make('mail_msg_cancelled')->label('Message - Cancelled')->rows(2),
            ]),
            Forms\Components\Section::make('Email text')->description('Placeholders: {order_number}, {total}, {customer_name}, {site_name}')->icon('heroicon-o-pencil-square')->schema([
                $T::make('mail_customer_subject')->label('Customer email subject'),
                Forms\Components\Textarea::make('mail_customer_intro')->label('Customer email intro')->rows(3),
                $T::make('mail_footer_note')->label('Customer email footer note'),
                $T::make('mail_admin_subject')->label('Admin email subject'),
            ]),
        ])->statePath('data');
    }

    public function save(): void
    {
        $state = $this->form->getState();
        $password = $state['mail_password'] ?? '';
        unset($state['mail_password']);
        foreach (['mail_notify_customer', 'mail_notify_admin'] as $k) $state[$k] = !empty($state[$k]) ? 'yes' : 'no';
        \App\Support\SettingsForm::persist($state);
        if (filled($password)) {
            Setting::set('mail_password_enc', Crypt::encryptString($password));
        }
        Setting::flush();
        $this->data['mail_password'] = '';

        Notification::make()->title('Email settings saved')->success()->send();
    }
}
