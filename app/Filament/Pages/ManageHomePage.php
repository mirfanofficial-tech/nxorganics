<?php
namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class ManageHomePage extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = null;
    protected static ?string $navigationGroup = 'Storefront';
    protected static ?int $navigationSort = 1;
    protected static ?string $navigationLabel = 'Home Page';
    protected static ?string $title = 'Home Page Content';
    protected static string $view = 'filament.pages.manage-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(\App\Support\SettingsForm::load());
    }

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\Action::make('view')->label('Preview home page')->icon('heroicon-o-arrow-top-right-on-square')->color('gray')->url(url('/'), true),
        ];
    }

    public function getSubheading(): ?string
    {
        return 'Edit every section of the home page, top to bottom. Slider slides, testimonials and blog posts are managed in their own menus.';
    }

    public function form(Form $form): Form
    {
        $F = Forms\Components\TextInput::class;
        $heading = fn (string $k) => [
            $F::make("{$k}_eyebrow")->label('Small heading'),
            $F::make("{$k}_title")->label('Title'),
            $F::make("{$k}_subtitle")->label('Subtitle'),
        ];
        $rep = fn (string $key, string $label, array $fields) => Forms\Components\Repeater::make($key)->label($label)
            ->schema($fields)->collapsible()->reorderableWithButtons()->defaultItems(0)->addActionLabel('Add')->columnSpanFull();
        $img = fn (string $k, string $label) => Forms\Components\FileUpload::make($k)->label($label)->image()->directory('home')->imageEditor()
            ->helperText('Leave empty to use the default image.');
        // On/off switch stored as 'yes'/'no' (a plain boolean could not be saved reliably as "off").
        $sw = fn (string $key, string $label, ?string $help = null) => Forms\Components\Toggle::make($key)->label($label)->helperText($help)
            ->onColor('success')
            ->formatStateUsing(fn ($state) => !in_array($state, ['no', '0', 0, false], true))
            ->dehydrateStateUsing(fn ($state) => $state ? 'yes' : 'no');
        $sec = fn (string $title, string $icon, array $schema, int $cols = 1) => Forms\Components\Section::make($title)->icon($icon)->columns($cols)->columnSpanFull()->schema($schema);

        return $form->schema([
            Forms\Components\Tabs::make('Home')->persistTabInQueryString()->columnSpanFull()->tabs([
                Forms\Components\Tabs\Tab::make('Sections on/off')->icon('heroicon-o-eye')->schema([
                    $sec('Show or hide home page sections', 'heroicon-o-eye', [
                        Forms\Components\Placeholder::make('sections_note')->hiddenLabel()->columnSpanFull()
                            ->content('Switch a section off to remove it from the home page. Your content is kept, so you can switch it back on any time. Press Save changes after switching.'),
                            $sw('show_hero', 'Hero banner', 'Main banner or slider at the top'),
                            $sw('show_trust', 'Trust strip', 'Free shipping, Cash on Delivery… icons under the hero'),
                            $sw('show_categories', 'Shop by category', 'Category cards'),
                            $sw('show_why', 'Why choose us', 'Benefit cards'),
                            $sw('show_bundles', 'Value bundles', 'Featured bundles (only shows when bundles exist)'),
                            $sw('show_bestsellers', 'Best sellers', 'Featured products'),
                            $sw('show_promo', 'Promo banner', 'Dark banner with two images'),
                            $sw('show_concern', 'Shop by concern', 'Tall image strips (hair fall, glow, acne…) after the bundles'),
                            $sw('show_collections', 'Featured collections', 'Collection cards'),
                            $sw('show_promise', 'Signature promise', 'Promise banner'),
                            $sw('show_testimonials', 'Customer reviews', 'Testimonials slider'),
                            $sw('show_blog', 'Blog posts', 'Latest articles'),
                            $sw('show_newsletter', 'Newsletter', 'Email sign-up'),
                            $sw('show_consult', 'Doctor consultation', 'Book a consultation block'),
                            $sw('show_instagram', 'Instagram gallery', 'Photo grid'),
                    ], 2),
                ]),
                Forms\Components\Tabs\Tab::make('Hero')->icon('heroicon-o-sparkles')->schema([
                    Forms\Components\Placeholder::make('hero_note')->hiddenLabel()->columnSpanFull()
                        ->content('Used when no active Home Slider exists. Active sliders replace the hero image, title and button (manage them under Content → Home Sliders).'),
                    $sec('Headline', 'heroicon-o-pencil-square', [
                        $F::make('hero_eyebrow')->label('Small heading')->columnSpanFull(),
                        $F::make('hero_title')->label('Title'),
                        $F::make('hero_title_accent')->label('Title (highlighted part)'),
                        Forms\Components\Textarea::make('hero_subtitle')->label('Subtitle')->rows(3)->columnSpanFull(),
                    ], 2),
                    $sec('Buttons', 'heroicon-o-cursor-arrow-rays', [
                        $F::make('hero_primary_text')->label('Primary button text'), $F::make('hero_primary_link')->label('Primary button link')->prefixIcon('heroicon-o-link'),
                        $F::make('hero_secondary_text')->label('Secondary button text'), $F::make('hero_secondary_link')->label('Secondary button link')->prefixIcon('heroicon-o-link'),
                    ], 2),
                    $sec('Image & badge', 'heroicon-o-photo', [
                        $img('hero_image', 'Hero image')->columnSpanFull(),
                        $F::make('hero_badge_title')->label('Badge title'), $F::make('hero_badge_text')->label('Badge text'),
                        $F::make('hero_rating_text')->label('Rating text')->columnSpanFull(),
                    ], 2),
                    $sec('Trust points & stats', 'heroicon-o-check-badge', [
                        $rep('hero_trust', 'Trust points', [$F::make('text')->required()]),
                        $rep('hero_stats', 'Hero stats', [$F::make('value')->required(), $F::make('label')->required()]),
                    ]),
                ]),
                Forms\Components\Tabs\Tab::make('Trust & categories')->icon('heroicon-o-shield-check')->schema([
                    $sec('Trust strip (below the hero)', 'heroicon-o-shield-check', [$rep('trust_strip', 'Items', [$F::make('text')->required()])]),
                    $sec('Categories section', 'heroicon-o-tag', $heading('categories')),
                ]),
                Forms\Components\Tabs\Tab::make('Why choose us')->icon('heroicon-o-heart')->schema([
                    $sec('Heading', 'heroicon-o-pencil-square', $heading('benefits')),
                    $sec('Benefit cards', 'heroicon-o-squares-plus', [
                        $rep('benefits', 'Cards', [
                            Forms\Components\Select::make('icon')->options(['leaf' => 'Leaf', 'shield' => 'Shield', 'badge' => 'Badge', 'truck' => 'Truck', 'support' => 'Support'])->default('leaf')->native(false)->selectablePlaceholder(false),
                            $F::make('title')->required(), Forms\Components\Textarea::make('desc')->label('Description')->rows(2),
                        ]),
                    ]),
                ]),
                Forms\Components\Tabs\Tab::make('Products & promo')->icon('heroicon-o-shopping-bag')->schema([
                    $sec('Best sellers heading', 'heroicon-o-fire', $heading('bestsellers')),
                    $sec('Promo banner', 'heroicon-o-megaphone', [
                        $F::make('promo_eyebrow')->label('Small heading'), $F::make('promo_title')->label('Title'),
                        Forms\Components\Textarea::make('promo_text')->label('Text')->rows(3)->columnSpanFull(),
                        $F::make('promo_button_text')->label('Button text'), $F::make('promo_button_link')->label('Button link')->prefixIcon('heroicon-o-link'),
                        $img('promo_image_1', 'Promo image 1'), $img('promo_image_2', 'Promo image 2'),
                    ], 2),
                    $sec('Shop by concern', 'heroicon-o-sparkles', [
                        $F::make('concern_eyebrow')->label('Small heading'), $F::make('concern_title')->label('Title'),
                        $F::make('concern_title_accent')->label('Title (highlighted word)'), $F::make('concern_subtitle')->label('Subtitle'),
                        $F::make('concern_button_text')->label('"Shop all" button text'), $F::make('concern_button_link')->label('"Shop all" button link'),
                        $rep('concerns', 'Concern strips (4 to 8 look best)', [
                            $F::make('title')->label('Name (shown vertically)')->required()->maxLength(14)->helperText('One short word is best, e.g. Hair Fall, Glow, Acne.'),
                            $F::make('keyword')->label('Products that match')->helperText('Word searched in product names and descriptions, e.g. hair. It also gives the product count and photos.'),
                            $F::make('desc')->label('Short description (shown on hover)'),
                            $F::make('link')->label('Custom link (optional)')->prefixIcon('heroicon-o-link')->helperText('Empty = the shop filtered by the matching word.'),
                            Forms\Components\FileUpload::make('image')->label('Tall photo (portrait works best)')->image()->directory('home')->imageEditor(),
                        ]),
                    ], 2),
                    $sec('Featured collections', 'heroicon-o-rectangle-group', [
                        $F::make('collections_eyebrow')->label('Small heading'), $F::make('collections_title')->label('Title'),
                        $rep('collections', 'Collection cards', [
                            $F::make('title')->required(), $F::make('desc')->label('Description'), $F::make('link')->prefixIcon('heroicon-o-link')->helperText('e.g. /shop?category=hair-care'),
                            Forms\Components\FileUpload::make('image')->image()->directory('home'),
                        ]),
                    ], 2),
                ]),
                Forms\Components\Tabs\Tab::make('Promise & reviews')->icon('heroicon-o-star')->schema([
                    $sec('Promise banner', 'heroicon-o-check-circle', [
                        $F::make('promise_eyebrow')->label('Small heading'), $F::make('promise_title')->label('Title'),
                        $F::make('promise_title_accent')->label('Title (highlighted word)'),
                        Forms\Components\Textarea::make('promise_text')->label('Text')->rows(3)->columnSpanFull(),
                        $rep('promise_points', 'Promise points', [$F::make('text')->required()]),
                    ], 2),
                    $sec('Testimonials heading', 'heroicon-o-chat-bubble-left-ellipsis', $heading('testimonials')),
                    $sec('Blog heading', 'heroicon-o-newspaper', $heading('blog')),
                    Forms\Components\Placeholder::make('entries_note')->hiddenLabel()->columnSpanFull()
                        ->content('The testimonials and blog posts themselves are managed under Content → Testimonials and Content → Blogs.'),
                ]),
                Forms\Components\Tabs\Tab::make('Newsletter, CTA & Instagram')->icon('heroicon-o-envelope')->schema([
                    $sec('Newsletter', 'heroicon-o-envelope', [
                        $F::make('newsletter_eyebrow')->label('Small heading'), $F::make('newsletter_title')->label('Title'),
                        Forms\Components\Textarea::make('newsletter_text')->label('Text')->rows(2)->columnSpanFull(),
                    ], 2),
                    $sec('Doctor consultation — heading', 'heroicon-o-calendar-days', [
                        Forms\Components\Placeholder::make('consult_note')->hiddenLabel()->columnSpanFull()
                            ->content('This section sits at the bottom of the home page. Phone, WhatsApp number and email come from Settings → Brand & contact.'),
                        $F::make('consult_title')->label('Section title'),
                        Forms\Components\Textarea::make('consult_subtitle')->label('Subtitle')->rows(2)->columnSpanFull(),
                    ], 2),
                    $sec('Doctor consultation — doctor card', 'heroicon-o-user-circle', [
                        Forms\Components\FileUpload::make('doctor_photo')->label('Doctor photo')->image()->avatar()->directory('home')->imageEditor()->imageCropAspectRatio('1:1')
                            ->helperText('Square photo works best. Leave empty to show a neutral avatar.')->columnSpanFull(),
                        $F::make('doctor_name')->label('Name'), $F::make('doctor_specialty')->label('Specialty'),
                        $F::make('doctor_qualification')->label('Qualifications')->columnSpanFull(),
                        $F::make('consult_mode_title')->label('Consultation type'), $F::make('consult_mode_text')->label('Consultation note'),
                        $sw('consult_profile_show', 'Show "View Profile" button'),
                        $F::make('consult_profile_text')->label('Profile button text'),
                        $F::make('consult_profile_link')->label('Profile button link')->prefixIcon('heroicon-o-link')->helperText('A page on your site such as /page/about-us, or a full https:// link.'),
                        $F::make('consult_book_text')->label('Appointment button text'),
                        $F::make('consult_book_link')->label('Appointment button link')->prefixIcon('heroicon-o-link')->helperText('Leave empty to open WhatsApp with a ready-made message.')->columnSpanFull(),
                    ], 2),
                    $sec('Doctor consultation — advice card', 'heroicon-o-chat-bubble-left-right', [
                        $F::make('consult_advice_title')->label('Title')->columnSpanFull(),
                        Forms\Components\Textarea::make('consult_advice_text')->label('Text')->rows(3)->columnSpanFull()
                            ->helperText('Type {phone} to insert your phone number automatically.'),
                        $F::make('consult_hours')->label('Opening hours')->columnSpanFull(),
                        $F::make('consult_whatsapp_text')->label('WhatsApp button text'), $F::make('consult_call_text')->label('Call button text'),
                        $F::make('consult_shop_text')->label('Shop button text'),
                    ], 2),
                    $sec('Instagram', 'heroicon-o-camera', [
                        $F::make('instagram_handle')->label('Handle')->prefix('@'), $F::make('instagram_title')->label('Title'),
                        $F::make('instagram_subtitle')->label('Subtitle')->columnSpanFull(),
                        $rep('instagram_images', 'Images', [Forms\Components\FileUpload::make('image')->image()->directory('home')]),
                    ], 2),
                ]),
            ]),
        ])->statePath('data');
    }

    public function save(): void
    {
        \App\Support\SettingsForm::persist($this->form->getState());
        Notification::make()->title('Home page saved')->success()->send();
    }
}
