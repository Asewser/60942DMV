<?php
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('friends', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user1_id');
            $table->unsignedBigInteger('user2_id');
            $table->date('start_date')->default(DB::raw('(curdate())'));
            $table->foreign('user1_id')->references('id')->on('users')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('user2_id')->references('id')->on('users')->onDelete('cascade')->onUpdate('cascade');
            $table->unique(['user1_id', 'user2_id'], 'uq');
            
        });

        DB::unprepared("
            CREATE TRIGGER ins_friend BEFORE INSERT ON friends FOR EACH ROW
            BEGIN
                IF NEW.user1_id = NEW.user2_id THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Попытка добавить себя в друзья';
                END IF;
            END
        ");

        DB::unprepared("
            CREATE TRIGGER upd_friend BEFORE UPDATE ON friends FOR EACH ROW
            BEGIN
                IF NEW.user1_id = NEW.user2_id THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Попытка добавить себя в друзья';
                END IF;
            END
        ");
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS ins_friend');
        DB::unprepared('DROP TRIGGER IF EXISTS upd_friend');
        Schema::dropIfExists('friends');
    }
};
