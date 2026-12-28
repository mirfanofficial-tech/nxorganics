<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BlogResource\Pages;
use App\Models\Blog;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class BlogResource extends Resource
{
    protected static ?string $model = Blog::class;
    protected static ?string $navigationIcon = null;
    protected static ?string $navigationGroup = 'Storefront';
    protected static ?int $navigationSort = 6;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Grid::make(['default' => 1, 'lg' => 3])->schema([
                Forms\Components\Group::make()->columnSpan(['lg' => 2])->schema([
                    Forms\Components\Section::make('Article')->icon('heroicon-o-document-text')->schema([
                        Forms\Components\TextInput::make('title')->required()->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, callable $set, ?\App\Models\Blog $record) => $record ? null : $set('slug', Str::slug((string) $state))),
                        Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true)->prefix('/blog/'),
                        Forms\Components\Textarea::make('excerpt')->rows(2)->helperText('Short summary shown on blog cards.'),
                        Forms\Components\RichEditor::make('content'),
                    ]),
                ]),
                Forms\Components\Group::make()->columnSpan(['lg' => 1])->schema([
                    Forms\Components\Section::make('Publishing')->icon('heroicon-o-paper-airplane')->schema([
                        Forms\Components\Toggle::make('is_published')->label('Published')->default(true),
                        Forms\Components\DateTimePicker::make('published_at')->helperText('Leave empty to publish immediately; set a future date to schedule.'),
                        Forms\Components\TextInput::make('sort_order')->integer()->default(0),
                    ]),
                    Forms\Components\Section::make('Cover image')->icon('heroicon-o-photo')->schema([
                        Forms\Components\FileUpload::make('image')->hiddenLabel()->image()->directory('blog')->imageEditor(),
                    ]),
                ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\ImageColumn::make('image')->label('')->width(88)->height(56)->extraImgAttributes(['style' => 'object-fit:cover;border-radius:10px'])->defaultImageUrl(fn () => \App\Support\Media::adminPlaceholder()),
            Tables\Columns\TextColumn::make('title')->searchable()->sortable()->limit(50)->weight('bold')->description(fn ($record) => \Illuminate\Support\Str::limit((string) $record->excerpt, 70)),
            Tables\Columns\TextColumn::make('status')->badge()->state(fn ($record) => !$record->is_published ? 'Draft' : ($record->published_at && $record->published_at->isFuture() ? 'Scheduled' : 'Live'))
                ->color(fn ($state) => match ($state) { 'Live' => 'success', 'Scheduled' => 'info', default => 'gray' }),
            Tables\Columns\ToggleColumn::make('is_published')->label('Published'),
            Tables\Columns\TextColumn::make('published_at')->label('Publish date')->dateTime('d M Y')->sortable()->placeholder('—'),
        ])->defaultSort('created_at', 'desc')->striped()
          ->recordUrl(fn ($record) => static::getUrl('edit', ['record' => $record]))
          ->filters([Tables\Filters\TernaryFilter::make('is_published')->label('Published')])
          ->actions([
              Tables\Actions\ActionGroup::make([
                  Tables\Actions\Action::make('view')->label('View on store')->icon('heroicon-o-arrow-top-right-on-square')->url(fn ($record) => url('/blog/' . $record->slug), true),
                  Tables\Actions\EditAction::make(),
                  Tables\Actions\DeleteAction::make(),
              ]),
          ])
          ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])])
          ->emptyStateHeading('No posts yet');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBlogs::route('/'),
            'create' => Pages\CreateBlog::route('/create'),
            'edit' => Pages\EditBlog::route('/{record}/edit'),
        ];
    }
}
