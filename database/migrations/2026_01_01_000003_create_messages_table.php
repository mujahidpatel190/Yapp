<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained('rooms')->cascadeOnDelete();
            $table->foreignUuid('user_id')->constrained('profiles');
            $table->string('username', 20);
            $table->string('text', 500);
            $table->timestampsTz();
            $table->timestampTz('deleted_at')->nullable();

            $table->index(['room_id', 'id']);
        });

        DB::statement('ALTER TABLE public.messages ENABLE ROW LEVEL SECURITY');
        DB::statement('
            CREATE POLICY "Authenticated users can read messages"
            ON public.messages
            FOR SELECT
            TO authenticated
            USING (true)
        ');

        DB::statement('ALTER PUBLICATION supabase_realtime ADD TABLE public.messages');
    }

    public function down(): void
    {
        DB::statement("
            DO $$
            BEGIN
                IF EXISTS (
                    SELECT 1
                    FROM pg_publication_tables
                    WHERE pubname = 'supabase_realtime'
                      AND schemaname = 'public'
                      AND tablename = 'messages'
                ) THEN
                    ALTER PUBLICATION supabase_realtime DROP TABLE public.messages;
                END IF;
            END $$;
        ");

        DB::statement('DROP POLICY IF EXISTS "Authenticated users can read messages" ON public.messages');
        Schema::dropIfExists('messages');
    }
};
