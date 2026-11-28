<?php

use App\Models\Biodata;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('home displays biodata from the database', function () {
    Biodata::query()->create([
        'name' => 'Rizki Eka Prasodjo',
        'nim' => '12.11.5866',
        'description' => 'Mengembangkan tampilan aplikasi.',
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Rizki Eka Prasodjo')
        ->assertSee('12.11.5866')
        ->assertSee('Mengembangkan tampilan aplikasi.');
});

test('biodata can be created updated and deleted', function () {
    $this->post(route('biodata.store'), [
        'name' => 'Andi Agus Salim',
        'nim' => '12.11.6018',
        'description' => 'Mengembangkan bagian backend.',
    ])->assertRedirect(route('home'));

    $biodata = Biodata::query()->where('nim', '12.11.6018')->firstOrFail();

    $this->put(route('biodata.update', $biodata), [
        'name' => 'Andi Salim',
        'nim' => '12.11.6018',
        'description' => 'Mengembangkan dan menguji backend.',
    ])->assertRedirect(route('home'));

    $this->assertDatabaseHas('biodata', [
        'id' => $biodata->id,
        'name' => 'Andi Salim',
        'description' => 'Mengembangkan dan menguji backend.',
    ]);

    $this->delete(route('biodata.destroy', $biodata))
        ->assertRedirect(route('home'));

    $this->assertDatabaseMissing('biodata', ['id' => $biodata->id]);
});

test('NIM must be unique', function () {
    Biodata::query()->create([
        'name' => 'Anggota Lama',
        'nim' => '123456',
        'description' => 'Anggota tim.',
    ]);

    $this->from(route('home'))
        ->post(route('biodata.store'), [
            'name' => 'Anggota Baru',
            'nim' => '123456',
            'description' => 'Anggota tim lainnya.',
        ])
        ->assertRedirect(route('home'))
        ->assertSessionHasErrors('nim');
});

test('biodata photos are stored on the public disk', function () {
    Storage::fake('public');

    $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jJeUAAAAASUVORK5CYII=', true);

    $this->post(route('biodata.store'), [
        'name' => 'Anggota Foto',
        'nim' => '999999',
        'description' => 'Anggota dengan foto.',
        'photo' => UploadedFile::fake()->createWithContent('foto.png', (string) $png),
    ])->assertRedirect(route('home'));

    $photoPath = Biodata::query()->where('nim', '999999')->value('photo_path');

    expect($photoPath)->not->toBeNull();
    Storage::disk('public')->assertExists($photoPath);
});
