<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('description')->nullable();
            $table->timestampsTz();
        });

        DB::statement('ALTER TABLE public.rooms ENABLE ROW LEVEL SECURITY');
        DB::statement('
            CREATE POLICY "Authenticated users can read rooms"
            ON public.rooms
            FOR SELECT
            TO authenticated
            USING (true)
        ');
    }

    public function down(): void
    {
        DB::statement('DROP POLICY IF EXISTS "Authenticated users can read rooms" ON public.rooms');
        Schema::dropIfExists('rooms');
    }
};
