<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->string('role')->default('pelapor')->after('email'));
        Schema::create('categories', function (Blueprint $t) {
            $t->id(); $t->string('name')->unique(); $t->timestamps();
        });
        Schema::create('statuses', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('color')->default('slate');
        });
        Schema::create('tickets', function (Blueprint $t) {
            $t->id();
            $t->string('code')->unique();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('category_id')->constrained();
            $t->foreignId('status_id')->constrained();
            $t->string('subject');
            $t->text('description');
            $t->string('priority')->default('sedang');
            $t->timestamps();
        });
        Schema::create('replies', function (Blueprint $t) {
            $t->id();
            $t->foreignId('ticket_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->text('body');
            $t->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('replies'); Schema::dropIfExists('tickets');
        Schema::dropIfExists('statuses'); Schema::dropIfExists('categories');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('role'));
    }
};
