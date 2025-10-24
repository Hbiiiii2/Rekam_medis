<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SakitResource\Pages;
use App\Filament\Resources\SakitResource\RelationManagers;
use App\Models\Sakit;
use Filament\Forms;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SakitResource extends Resource
{
    protected static ?string $model = Sakit::class;
    protected static ?string $navigationLabel = 'Penyakit';

    protected static ?string $navigationIcon = 'heroicon-o-exclamation-circle';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('kode_sakit')->label('Kode Penyakit'),
                TextInput::make('nama_sakit')->label('Nama Penyakit'),
                Textarea::make('deskripsi_sakit')->label('Deskripsi Penyakit')
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('kode_sakit'),
                TextColumn::make('nama_sakit'),
                TextColumn::make('deskripsi_sakit')->limit(65),

            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSakits::route('/'),
            'create' => Pages\CreateSakit::route('/create'),
            'edit' => Pages\EditSakit::route('/{record}/edit'),
        ];
    }
}
