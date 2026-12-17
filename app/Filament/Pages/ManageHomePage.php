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
        $sec = fn (string $title, string $icon, array $schema, int $cols = 1) => Forms\Components\Section::make($title)->icon($icon)->columns($cols)->columnSpanFull()->schema($schema);

        return $form->schema([
            Forms\Components\Tabs::make('Home')->persistTabInQueryString()->columnSpanFull()->tabs([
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
                    $sec('Final call to action', 'heroicon-o-cursor-arrow-rays', [
                        $F::make('cta_eyebrow')->label('Small heading'), $F::make('cta_title')->label('Title'),
                        Forms\Components\Textarea::make('cta_text')->label('Text')->rows(2)->columnSpanFull(),
                        $F::make('cta_primary_text')->label('Primary button text'), $F::make('cta_whatsapp_text')->label('WhatsApp button text'),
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
