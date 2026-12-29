Schema::create('books', function (Blueprint $table) {
    $table->id();
    $table->foreignId('category_id')->constrained()->cascadeOnDelete();
    $table->string('isbn')->unique();
    $table->string('title');
    $table->string('author');
    $table->string('publisher')->nullable();
    $table->year('publish_year')->nullable();
    $table->string('shelf_location', 50)->nullable();
    $table->unsignedInteger('stock_total')->default(0);
    $table->unsignedInteger('stock_available')->default(0);
    $table->timestamps();
});