for the laravel model - 

Schema::create('properties', function (Blueprint $table) {
        $table->uuid('id')->primary();
        $table->string('address');
        $table->string('asset_type');
        $table->string('condition');
        $table->json('features')->nullable();
        $table->json('financials')->nullable();
        $table->foreignId('owner_id')->constrained('users');
        $table->timestamps();
    });
}

1. i used uuid to better enhance the security of the data and improve its scalability.
2. i added address to implement the deduplication of data. my logic is that no two property will have an exact address.


