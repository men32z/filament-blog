<?php

namespace App\Filament\Pages;

use Filament\Actions\Action;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions as SchemaActions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form as SchemaForm;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use YourVendor\FilamentBlog\Settings\BlogSettings;

class BlogSettingsPage extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static string|\UnitEnum|null $navigationGroup = 'Blog';

    protected static ?string $navigationLabel = 'Blog Settings';

    protected static ?string $title = 'Blog Settings';

    protected static ?int $navigationSort = 99;

    protected string $view = 'filament-blog::pages.blog-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $settings = app(BlogSettings::class);

        $this->form->fill([
            'blog_title'          => $settings->blog_title,
            'blog_description'    => $settings->blog_description,
            'api_enabled'         => $settings->api_enabled,
            'posts_enabled'       => $settings->posts_enabled,
            'posts_per_page'      => $settings->posts_per_page,
            'show_author'         => $settings->show_author,
            'show_published_date' => $settings->show_published_date,
            'categories_enabled'  => $settings->categories_enabled,
            'tags_enabled'        => $settings->tags_enabled,
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('General')
                    ->description('Public-facing blog metadata.')
                    ->schema([
                        Forms\Components\TextInput::make('blog_title')
                            ->label('Blog Title')
                            ->required()
                            ->maxLength(100),

                        Forms\Components\Textarea::make('blog_description')
                            ->label('Blog Description')
                            ->rows(2)
                            ->maxLength(300),
                    ])->columns(1),

                Section::make('REST API')
                    ->description('Control access to the blog REST API.')
                    ->schema([
                        Forms\Components\Toggle::make('api_enabled')
                            ->label('Enable API')
                            ->helperText('Disable to block all /api/blog/* endpoints (returns 503).'),
                    ]),

                Section::make('Posts')
                    ->schema([
                        Forms\Components\Toggle::make('posts_enabled')
                            ->label('Show Posts on Frontend'),

                        Forms\Components\TextInput::make('posts_per_page')
                            ->label('Posts Per Page')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(100)
                            ->default(10),

                        Forms\Components\Toggle::make('show_author')
                            ->label('Show Author Name'),

                        Forms\Components\Toggle::make('show_published_date')
                            ->label('Show Published Date'),
                    ])->columns(2),

                Section::make('Categories')
                    ->schema([
                        Forms\Components\Toggle::make('categories_enabled')
                            ->label('Enable Categories')
                            ->helperText('Show category filters and browsing pages on the frontend.'),
                    ]),

                Section::make('Tags')
                    ->schema([
                        Forms\Components\Toggle::make('tags_enabled')
                            ->label('Enable Tags')
                            ->helperText('Show tag filters and browsing pages on the frontend.'),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data     = $this->form->getState();
        $settings = app(BlogSettings::class);

        foreach ($data as $key => $value) {
            if (property_exists($settings, $key)) {
                $settings->$key = $value;
            }
        }

        $settings->save();

        Notification::make()
            ->success()
            ->title('Settings saved')
            ->send();
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            SchemaForm::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    SchemaActions::make($this->getFormActions())
                        ->alignment($this->getFormActionsAlignment()),
                ]),
        ]);
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Save settings')
                ->submit('save'),
        ];
    }
}
