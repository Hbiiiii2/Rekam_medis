<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PasienResource\Pages;
use App\Filament\Resources\PasienResource\RelationManagers;
use App\Filament\Resources\PasienResource\RelationManagers\PemeriksaanRelationManager;
use App\Models\Pasien;
use Filament\Forms;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PasienResource extends Resource
{
    protected static ?string $model = Pasien::class;
    
    protected static ?string $navigationLabel = 'Pasien';

    protected static ?string $navigationIcon = 'heroicon-o-user';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('no_pasien'),
                TextInput::make('nama_pasien'),
                TextInput::make('telepon'),
                Fieldset::make('Alamat')->schema([
                    TextInput::make('jalan')->label('Jalan'),
                    TextInput::make('wilayah'),
                    Select::make('kode_pos')
                        ->label('Kode Pos')
                        ->relationship('daerah', 'kode_pos')
                        ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->kode_pos} - {$record->kecamatan}")
                        ->searchable()
                        ->preload(),
                ])->columns(2)
                
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('no_pasien')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('nama_pasien')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('telepon')
                    ->searchable(),
                Tables\Columns\TextColumn::make('tgl_pendaftaran')
                    ->label('Tanggal Pendaftaran')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('daerah.kelurahan')
                    ->label('Kelurahan')
                    ->searchable(),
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
            PemeriksaanRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPasiens::route('/'),
            'create' => Pages\CreatePasien::route('/create'),
            'edit' => Pages\EditPasien::route('/{record}/edit'),
        ];
    }
}
