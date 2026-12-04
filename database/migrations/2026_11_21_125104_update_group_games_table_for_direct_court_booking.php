
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add nullable columns first so existing rows do not receive an
        // invalid court_id while the table is being altered.
        if (! Schema::hasColumn('group_games', 'court_id')) {
            Schema::table('group_games', function (Blueprint $table) {
                $table->foreignId('court_id')->nullable()->after('admin_id');
            });
        } else {
            // Earlier attempts may have added this column as NOT NULL.
            Schema::table('group_games', function (Blueprint $table) {
                $table->unsignedBigInteger('court_id')->nullable()->change();
            });
        }

        Schema::table('group_games', function (Blueprint $table) {
            if (! Schema::hasColumn('group_games', 'game_date')) {
                $table->date('game_date')->nullable();
            }
            if (! Schema::hasColumn('group_games', 'start_time')) {
                $table->time('start_time')->nullable();
            }
            if (! Schema::hasColumn('group_games', 'end_time')) {
                $table->time('end_time')->nullable();
            }
        });

        // Preserve the court and schedule from legacy bookings when their
        // relationship is still present (for example on a fresh migration).
        if (Schema::hasColumn('group_games', 'booking_id')) {
            // Read the joined rows first: joined UPDATE expressions are not
            // portable between MySQL and SQLite's Laravel query grammar.
            DB::table('group_games')
                ->join('bookings', 'bookings.id', '=', 'group_games.booking_id')
                ->whereNull('group_games.court_id')
                ->select([
                    'group_games.id as game_id',
                    'bookings.court_id',
                    'bookings.booking_date',
                    'bookings.start_time',
                    'bookings.end_time',
                ])
                ->chunkById(500, function ($games) {
                    foreach ($games as $game) {
                        DB::table('group_games')
                            ->where('id', $game->game_id)
                            ->update([
                                'court_id' => $game->court_id,
                                'game_date' => $game->booking_date,
                                'start_time' => $game->start_time,
                                'end_time' => $game->end_time,
                            ]);
                    }
                }, 'group_games.id', 'game_id');

            // MySQL requires the supporting index to remain until after the FK.
            Schema::table('group_games', function (Blueprint $table) {
                $table->dropForeign(['booking_id']);
            });
            if (Schema::hasIndex('group_games', 'group_games_booking_id_unique')) {
                Schema::table('group_games', function (Blueprint $table) {
                    $table->dropUnique('group_games_booking_id_unique');
                });
            }
            Schema::table('group_games', function (Blueprint $table) {
                $table->dropColumn('booking_id');
            });
        }

        // Nullable legacy rows are retained without inventing a court or time.
        // Clear zero or stale IDs left by an earlier failed, non-nullable
        // column addition before asking MySQL to enforce the foreign key.
        DB::table('group_games')
            ->whereNotNull('court_id')
            ->whereNotIn('court_id', DB::table('courts')->select('id'))
            ->update(['court_id' => null]);

        if (! Schema::hasIndex('group_games', 'group_games_court_id_foreign')) {
            Schema::table('group_games', function (Blueprint $table) {
                $table->foreign('court_id', 'group_games_court_id_foreign')
                    ->references('id')->on('courts')->restrictOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::table('group_games', function (Blueprint $table) {
            $table->dropConstrainedForeignId('court_id');

            $table->dropColumn([
                'game_date',
                'start_time',
                'end_time',
            ]);
        });

        Schema::table('group_games', function (Blueprint $table) {
            $table->foreignId('booking_id')
                ->nullable()
                ->unique()
                ->constrained('bookings')
                ->nullOnDelete();
        });
    }
};
