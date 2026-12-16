<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('username', 20)->unique();
            $table->string('avatar_color', 7);
            $table->string('role', 20)->default('user');
            $table->boolean('is_banned')->default(false);
            $table->timestampsTz();
        });

        DB::statement('
            ALTER TABLE public.profiles
            ADD CONSTRAINT profiles_id_fkey
            FOREIGN KEY (id) REFERENCES auth.users(id) ON DELETE CASCADE
        ');

        DB::statement('ALTER TABLE public.profiles ENABLE ROW LEVEL SECURITY');
        DB::statement('
            CREATE POLICY "Authenticated users can read profiles"
            ON public.profiles
            FOR SELECT
            TO authenticated
            USING (true)
        ');
    }

    public function down(): void
    {
        DB::statement('DROP POLICY IF EXISTS "Authenticated users can read profiles" ON public.profiles');
        Schema::dropIfExists('profiles');
    }
};
