// 1. Tabel users (Bawaan Laravel, disesuaikan)
Schema::create('users', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('email')->unique();
    $table->string('password');
    $table->enum('role', ['admin', 'penjaga'])->default('penjaga');
    $table->rememberToken();
    $table->timestamps();
    $table->softDeletes(); 
});

// 2. Tabel kolom_pendaki (Master Form Dinamis - EAV)
Schema::create('kolom_pendaki', function (Blueprint $table) {
    $table->id();
    $table->enum('target', ['pendakian', 'pendaki'])->default('pendaki'); 
    $table->string('label');
    $table->string('nama_kolom')->unique(); 
    $table->enum('tipe', [
        'text', 'number', 'email', 'date', 'textarea', 
        'select', 'radio', 'checkbox', 'file'
    ]);
    $table->boolean('is_required')->default(true);
    $table->json('opsi_json')->nullable();    
    $table->integer('urutan')->default(0);
    $table->boolean('is_active')->default(true);
    $table->timestamps();
    $table->softDeletes();
});

// 3. Tabel master_barang_bawaan (Master Data Logistik)
Schema::create('master_barang_bawaan', function (Blueprint $table) {
    $table->id();
    $table->string('nama_barang')->unique();
    $table->string('satuan')->default('pcs'); 
    $table->boolean('is_active')->default(true);
    $table->integer('urutan')->default(0);
    $table->timestamps();
    $table->softDeletes();
});

// 4. Tabel pendakian (Data Induk Rombongan/Sendiri)
Schema::create('pendakian', function (Blueprint $table) {
    $table->id();
    $table->string('kode_pendakian')->unique(); 
    $table->enum('tipe_perjalanan', ['sendiri', 'kelompok']);
    $table->enum('status', ['naik', 'turun'])->default('naik');
    $table->timestamp('waktu_naik')->nullable();
    $table->timestamp('waktu_turun')->nullable();
    
    // Fitur Denda
    $table->decimal('nominal_denda', 15, 2)->default(0);
    $table->string('foto_bukti_denda')->nullable();
    $table->text('keterangan_denda')->nullable();
    
    $table->foreignId('petugas_id')->constrained('users'); 
    $table->timestamps();
    $table->softDeletes();
});

// 5. Tabel pendaki (Data Personal - Dengan Auto Complete Index)
Schema::create('pendaki', function (Blueprint $table) {
    $table->id();
    $table->foreignId('pendakian_id')->constrained('pendakian')->onDelete('cascade');
    $table->boolean('is_ketua')->default(false); 
    $table->string('nama_lengkap');
    $table->string('nomor_telepon')->index(); 
    $table->timestamps();
    $table->softDeletes();
});

// 6. Tabel nilai_kolom_pendaki (Jawaban Form Dinamis)
Schema::create('nilai_kolom_pendaki', function (Blueprint $table) {
    $table->id();
    $table->foreignId('pendaki_id')->constrained('pendaki')->onDelete('cascade');
    $table->foreignId('kolom_pendaki_id')->constrained('kolom_pendaki')->onDelete('cascade');
    $table->text('nilai_text')->nullable();       
    $table->string('file_path')->nullable(); 
    $table->timestamps();
    $table->unique(['pendaki_id', 'kolom_pendaki_id']); 
});

// 7. Tabel logistik_pendakian (Barang Bawaan - Mendukung Barang Custom)
Schema::create('logistik_pendakian', function (Blueprint $table) {
    $table->id();
    $table->foreignId('pendakian_id')->constrained('pendakian')->onDelete('cascade');
    $table->foreignId('master_barang_id')->nullable()->constrained('master_barang_bawaan')->onDelete('cascade');
    $table->string('nama_barang_custom')->nullable(); 
    $table->integer('jumlah_bawa')->default(0);  
    $table->integer('jumlah_turun')->default(0); 
    $table->timestamps();
});