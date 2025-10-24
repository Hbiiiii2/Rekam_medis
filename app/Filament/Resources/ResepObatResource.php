<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Set;
use Filament\Forms\Form;
use App\Models\ResepObat;
use Filament\Tables\Table;
use App\Models\Pemeriksaan;
use Filament\Resources\Resource;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\ResepObatResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\ResepObatResource\RelationManagers;

class ResepObatResource extends Resource
{
    protected static ?string $model = ResepObat::class;

    protected static ?string $navigationLabel = "Resep Obat";

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';

    protected static ?string $modelLabel = 'Resep Obat';

    protected static ?string $pluralModelLabel = 'Resep Obat';

    protected static ?int $navigationSort = 4;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['pemeriksaan.pasien', 'obat']);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Pemeriksaan')
                    ->description('Pilih data pemeriksaan untuk resep obat')
                    ->schema([
                        Select::make('no_rm')
                            ->label('Nomor Rekam Medis')
                            ->options(function () {
                                return Pemeriksaan::with('pasien')->get()->mapWithKeys(function ($pemeriksaan) {
                                    return [$pemeriksaan->no_rm => "{$pemeriksaan->no_rm} - {$pemeriksaan->pasien->nama_pasien}"];
                                });
                            })
                            ->searchable()
                            ->required()
                            ->live()
                            ->afterStateUpdated(function (Set $set, ?string $state) {
                                if (blank($state)) {
                                    $set('tgl_pemeriksaan', null);
                                    $set('nama_pasien', null);
                                    return;
                                }

                                $pemeriksaan = Pemeriksaan::with('pasien')->where('no_rm', $state)->first();
                                if ($pemeriksaan) {
                                    $set('tgl_pemeriksaan', $pemeriksaan->tgl_pemeriksaan);
                                    $set('nama_pasien', $pemeriksaan->pasien->nama_pasien);
                                }
                            })
                            ->columnSpanFull(),

                        DatePicker::make('tgl_pemeriksaan')
                            ->label('Tanggal Pemeriksaan')
                            ->required()
                            ->disabled()
                            ->dehydrated()
                            ->columnSpan(1),

                        TextInput::make('nama_pasien')
                            ->label('Nama Pasien')
                            ->disabled()
                            ->dehydrated(false)
                            ->columnSpan(1),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Detail Resep Obat')
                    ->description('Informasi obat dan dosis yang diresepkan')
                    ->schema([
                        Select::make('kode_obat')
                            ->label('Pilih Obat')
                            ->options(function () {
                                return \App\Models\Obat::all()->mapWithKeys(function ($obat) {
                                    return [$obat->kode_obat => "{$obat->kode_obat} - {$obat->nama_obat}"];
                                });
                            })
                            ->searchable()
                            ->preload()
                            ->required()
                            ->live()
                            ->afterStateUpdated(function (Set $set, ?string $state) {
                                if ($state) {
                                    $obat = \App\Models\Obat::where('kode_obat', $state)->first();
                                    if ($obat) {
                                        $set('nama_obat', $obat->nama_obat);
                                    }
                                }
                            })
                            ->columnSpan(1),

                        TextInput::make('nama_obat')
                            ->label('Nama Obat')
                            ->disabled()
                            ->dehydrated(false)
                            ->columnSpan(1),

                        TextInput::make('dosis')
                            ->label('Dosis')
                            ->required()
                            ->placeholder('Contoh: 3x1 sehari')
                            ->helperText('Masukkan dosis yang tepat sesuai anjuran dokter')
                            ->columnSpanFull(),

                        // TextInput::make('jumlah')
                        //     ->label('Jumlah Obat')
                        //     ->numeric()
                        //     ->default(1)
                        //     ->minValue(1)
                        //     ->maxValue(999)
                        //     ->required()
                        //     ->suffix('buah')
                        //     ->columnSpan(1),

                        // Select::make('satuan')
                        //     ->label('Satuan')
                        //     ->options([
                        //         'tablet' => 'Tablet',
                        //         'kapsul' => 'Kapsul',
                        //         'botol' => 'Botol',
                        //         'sachet' => 'Sachet',
                        //         'ml' => 'ML',
                        //         'gram' => 'Gram',
                        //     ])
                        //     ->default('tablet')
                        //     ->required()
                        //     ->columnSpan(1),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('no_rm')
                    ->label('No. RM')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->color('primary'),

                Tables\Columns\TextColumn::make('pemeriksaan.pasien.nama_pasien')
                    ->label('Nama Pasien')
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),

                Tables\Columns\TextColumn::make('pemeriksaan.tgl_pemeriksaan')
                    ->label('Tgl. Pemeriksaan')
                    ->date('d/m/Y')
                    ->sortable()
                    ->color('gray'),

                Tables\Columns\TextColumn::make('obat.nama_obat')
                    ->label('Nama Obat')
                    ->searchable()
                    ->sortable()
                    ->weight('medium')
                    ->wrap(),

                Tables\Columns\TextColumn::make('dosis')
                    ->label('Dosis')
                    ->searchable()
                    ->badge()
                    ->color('success'),

                // Tables\Columns\TextColumn::make('created_at')
                //     ->label('Dibuat')
                //     ->dateTime('d/m/Y H:i')
                //     ->sortable()
                //     ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('no_rm')
                    ->label('No. RM')
                    ->options(Pemeriksaan::with('pasien')->get()->pluck('pasien.nama_pasien', 'no_rm'))
                    ->searchable(),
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
            ])
            // ->defaultSort()
            ->striped()
            ->paginated([10, 25, 50, 100]);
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
            'index' => Pages\ListResepObats::route('/'),
            'create' => Pages\CreateResepObat::route('/create'),
            'edit' => Pages\EditResepObat::route('/{record}/edit'),
        ];
    }
}
