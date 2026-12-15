<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    private array $tables = [
        'users',
        'students',
        'companies',
        'internships',
        'placements',
        'applications',
        'opportunities',
        'workproofs',
        'internship_logs',
        'skill_gaps',
        'blind_evaluations',
        'team_match_profiles',
        'interview_memories',
    ];

    public function up(): void
    {
        foreach ($this->tables as $tableName) {
            if (! Schema::hasTable($tableName)) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table): void {
                if (! Schema::hasColumn($table->getTable(), 'uuid')) {
                    $table->uuid('uuid')->nullable()->unique()->after('id');
                }

                if (! Schema::hasColumn($table->getTable(), 'deleted_at')) {
                    $table->softDeletes();
                }
            });

            DB::table($tableName)
                ->whereNull('uuid')
                ->select('id')
                ->orderBy('id')
                ->get()
                ->each(function (object $record) use ($tableName): void {
                    DB::table($tableName)
                        ->where('id', $record->id)
                        ->update(['uuid' => (string) Str::uuid()]);
                });
        }
    }

    public function down(): void
    {
        foreach ($this->tables as $tableName) {
            if (! Schema::hasTable($tableName)) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table): void {
                if (Schema::hasColumn($table->getTable(), 'deleted_at')) {
                    $table->dropSoftDeletes();
                }

                if (Schema::hasColumn($table->getTable(), 'uuid')) {
                    $table->dropUnique(['uuid']);
                    $table->dropColumn('uuid');
                }
            });
        }
    }
};
