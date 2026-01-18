<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
         Schema::create('adminblogs', function (Blueprint $table) {
        $table->id();
        $table->string('blogstitle');
        $table->text('blogscontent');
        $table->string('blogsimage')->nullable();
        $table->timestamps();
    });
    }

    public function down()
    {
        Schema::dropIfExists('adminblogs');
    }
};
