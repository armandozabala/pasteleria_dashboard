<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCloudinaryImagesTable extends Migration
{
    public function up()
    {
        Schema::create('cloudinary_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('public_id');
            $table->string('image_url');
            $table->string('modelo')->nullable();
            $table->unsignedBigInteger('model_id')->nullable();
            $table->timestamps();
            
            $table->index(['user_id', 'modelo']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('cloudinary_images');
    }
}
