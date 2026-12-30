<?php
namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class ManageSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = null;
    protected static ?string $navigationGroup = 'Settings';
    protected static ?int $navigationSort = 1;
    protected static ?string $navigationLabel = 'General Settings';
    protected static ?string $title = 'Site Settings';
    protected static string $view = 'filament.pages.manage-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(\App\Support\SettingsForm::load());
    }

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\Action::make('view')->label('View website')->icon('heroicon-o-arrow-top-right-on-square')->color('gray')->url(url('/'), true),
        ];
    }

    public function getSubheading(): ?string
    {
        return 'Business details, shipping, shop page text and footer — used across the whole website.';
    }

    public function form(Form $form): Form
    {
        $T = Forms\Components\TextInput::class;

        return $form
            ->schema([
                Forms\Components\Tabs::make('Settings')->persistTabInQueryString()->columnSpanFull()->tabs([
                    Forms\Components\Tabs\Tab::make('Brand & contact')->icon('heroicon-o-building-storefront')->schema([
                        Forms\Components\Section::make('Business')->description('Shown in the header, footer and on contact pages.')->icon('heroicon-o-identification')->columns(2)->schema([
                            $T::make('site_name')->label('Site name')->required()->prefixIcon('heroicon-o-tag'),
                            $T::make('site_tagline')->label('Tagline'),
                            $T::make('address')->label('Address')->prefixIcon('heroicon-o-map-pin')->columnSpanFull(),
                        ]),
                        Forms\Components\Section::make('Logo & favicon')->description('Upload your own branding. Leave a field empty to use the built-in default.')->icon('heroicon-o-photo')->columns(2)->schema([
                            Forms\Components\FileUpload::make('site_logo')->label('Website logo (header)')->image()->directory('branding')->imageEditor()->maxSize(2048)
                                ->helperText('Transparent PNG/SVG, about 400×160 px. Also used in the footer unless you upload a footer logo.'),
                            Forms\Components\FileUpload::make('footer_logo')->label('Footer logo (optional)')->image()->directory('branding')->maxSize(2048)
                                ->helperText('Light/white version for the dark footer. Empty = the header logo is turned white automatically.'),
                            Forms\Components\FileUpload::make('site_favicon')->label('Favicon')->directory('branding')->maxSize(512)
                                ->acceptedFileTypes(['image/png', 'image/x-icon', 'image/vnd.microsoft.icon', 'image/svg+xml', 'image/webp'])
                                ->helperText('Square PNG, ICO or SVG, at least 64×64 px. Shown in the browser tab (website and admin).'),
                            Forms\Components\FileUpload::make('admin_logo')->label('Admin panel logo')->image()->directory('branding')->maxSize(2048)
                                ->helperText('Shown in the admin sidebar and login page. Empty = default NX mark.'),
                        ]),
                        Forms\Components\Section::make('Contact')->icon('heroicon-o-phone')->columns(2)->schema([
                            $T::make('phone')->label('Phone')->tel()->prefixIcon('heroicon-o-phone'),
                            $T::make('email')->label('Email')->email()->prefixIcon('heroicon-o-envelope'),
                            $T::make('whatsapp')->label('WhatsApp number')->prefixIcon('heroicon-o-chat-bubble-left-right')->helperText('Digits only, with country code, no +. Example: 923001234567'),
                        ]),
                        Forms\Components\Section::make('Social media')->icon('heroicon-o-share')->columns(2)->schema([
                            $T::make('facebook')->label('Facebook URL')->url()->prefixIcon('heroicon-o-link'),
                            $T::make('instagram')->label('Instagram URL')->url()->prefixIcon('heroicon-o-link'),
                        ]),
                    ]),
                    Forms\Components\Tabs\Tab::make('Store & shipping')->icon('heroicon-o-truck')->schema([
                        Forms\Components\Section::make('Shipping')->icon('heroicon-o-truck')->columns(2)->schema([
                            $T::make('shipping_cost')->label('Shipping cost')->numeric()->prefix('Rs')->minValue(0),
                            $T::make('free_shipping_over')->label('Free shipping over')->numeric()->prefix('Rs')->minValue(0)->helperText('Orders at or above this amount (after discounts) ship free.'),
                        ]),
                        Forms\Components\Section::make('Announcement bar')->description('The thin bar at the very top of the website.')->icon('heroicon-o-megaphone')->schema([
                            $T::make('announcement_text')->label('Main message')->helperText('Empty = "Free Shipping on Orders Over Rs. X", built from the value above.'),
                            Forms\Components\Repeater::make('announcement_items')->label('Extra items')->schema([$T::make('text')->required()->hiddenLabel()])->defaultItems(0)->addActionLabel('Add item')->reorderable(),
                        ]),
                    ]),
                    Forms\Components\Tabs\Tab::make('Shop page')->icon('heroicon-o-shopping-bag')->schema([
                        Forms\Components\Section::make('Page header')->description('Text at the top of /shop. Choosing a category shows that category\'s own name and description instead.')->icon('heroicon-o-window')->columns(2)->schema([
                            $T::make('shop_eyebrow')->label('Small heading'),
                            $T::make('shop_title')->label('Title'),
                            Forms\Components\Textarea::make('shop_subtitle')->label('Subtitle')->rows(2)->columnSpanFull(),
                        ]),
                        Forms\Components\Section::make('Layout & messages')->icon('heroicon-o-squares-2x2')->columns(2)->schema([
                            $T::make('shop_per_page')->label('Products per page')->numeric()->minValue(4)->maxValue(60),
                            $T::make('shop_badge_text')->label('Toolbar badge'),
                            $T::make('shop_help_title')->label('Help box title'),
                            $T::make('shop_help_text')->label('Help box text'),
                            $T::make('shop_empty_text')->label('"No products found" message')->columnSpanFull(),
                        ]),
                    ]),
                    Forms\Components\Tabs\Tab::make('Footer & SEO')->icon('heroicon-o-magnifying-glass')->schema([
                        Forms\Components\Section::make('Footer')->icon('heroicon-o-bars-3-bottom-left')->schema([
                            Forms\Components\Textarea::make('footer_about')->label('About text')->rows(4),
                        ]),
                        Forms\Components\Section::make('Payment methods (footer)')->description('The "We accept" row of payment logos above the copyright line.')->icon('heroicon-o-credit-card')->columns(2)->schema([
                            Forms\Components\Toggle::make('show_payment_methods')->label('Show payment methods in footer')->onColor('success')->columnSpanFull()
                                ->formatStateUsing(fn ($state) => !in_array($state, ['no', '0', 0, false], true))
                                ->dehydrateStateUsing(fn ($state) => $state ? 'yes' : 'no'),
                            $T::make('payment_title')->label('Heading')->placeholder('We accept'),
                            $T::make('payment_note')->label('Small note (optional)')->placeholder('Secure checkout'),
                            Forms\Components\Repeater::make('payment_methods')->label('Methods')->columnSpanFull()->collapsible()->reorderableWithButtons()->addActionLabel('Add payment method')->defaultItems(0)->schema([
                                $T::make('name')->label('Name')->required()->helperText('Cash on Delivery, Visa, Mastercard, JazzCash, Easypaisa and Bank Transfer get a built-in icon automatically.'),
                                Forms\Components\FileUpload::make('logo')->label('Own logo (optional)')->image()->directory('branding')->maxSize(512)->helperText('Small PNG/SVG, about 120x60 px. Empty = built-in icon / name.'),
                            ])->columns(2),
                        ]),
                        Forms\Components\Section::make('Search engines')->icon('heroicon-o-magnifying-glass')->schema([
                            Forms\Components\Textarea::make('meta_description')->label('Default meta description')->rows(3)->maxLength(170)->helperText('Used on pages that do not have their own description (aim for under 160 characters).'),
                        ]),
                    ]),
                    Forms\Components\Tabs\Tab::make('Appearance')->icon('heroicon-o-paint-brush')->schema([
                        Forms\Components\Section::make('Theme')->description('Look and feel of the admin panel and website.')->icon('heroicon-o-swatch')->schema([
                            Forms\Components\Radio::make('theme_mode')->label('Theme mode')->options(['light' => 'Light', 'dark' => 'Dark'])->default('light')->inline(),
                        ]),
                    ]),
                ]),
            ])->statePath('data');
    }

    public function save(): void
    {
        \App\Support\SettingsForm::persist($this->form->getState());

        Notification::make()
            ->title('Settings saved successfully')
            ->success()
            ->send();
    }
}
