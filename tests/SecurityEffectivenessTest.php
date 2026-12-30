<?php

declare(strict_types=1);

final class SecurityEffectivenessTest
{
    public function testArticleUploadValidatesImageTypeAndSize(): void
    {
        $source = (string) file_get_contents(APP_ROOT . '/app/Controllers/Admin.php');
        expectTrue(substr_count($source, 'is_image[gambar_file]') === 2, 'Tambah dan ubah artikel harus memvalidasi gambar.');
        expectTrue(substr_count($source, 'mime_in[gambar_file,image/jpg,image/jpeg,image/png,image/webp]') === 2, 'MIME gambar harus dibatasi.');
        expectTrue(substr_count($source, 'ext_in[gambar_file,jpg,jpeg,png,webp]') === 2, 'Ekstensi gambar harus dibatasi.');
        expectTrue(substr_count($source, 'max_size[gambar_file,2048]') === 2, 'Ukuran gambar harus dibatasi.');
        expectTrue(strpos($source, 'image/svg') === false, 'SVG tidak boleh diterima pada upload artikel.');
    }

    public function testGejalaUpdateExcludesCurrentRowFromDuplicateCheck(): void
    {
        $model = (string) file_get_contents(APP_ROOT . '/app/Models/gejalaModel.php');
        $controller = (string) file_get_contents(APP_ROOT . '/app/Controllers/Admin.php');

        expectTrue(strpos($model, 'validateGejala($kategori, $gejala, $excludeId = null)') !== false, 'validateGejala harus menerima excludeId.');
        expectTrue(strpos($model, "where('id_gejala !=', (int) \$excludeId)") !== false, 'Duplicate check harus mengecualikan row saat ini.');
        expectTrue(strpos($controller, 'validateGejala($kategori, $gejala, $idGejala)') !== false, 'updateGejala harus mengirim ID yang diubah.');
    }

    public function testAdminAndProfileOutputsAreEscaped(): void
    {
        $paths = [
            'app/Views/admin/detail.php',
            'app/Views/admin/fragments/gejala.php',
            'app/Views/admin/fragments/penyakit.php',
            'app/Views/admin/fragments/sample.php',
            'app/Views/admin/fragments/userlist.php',
            'app/Views/user/profile.php',
            'app/Views/user/hasildiagnosis.php',
            'app/Views/user/prosesdiagnosis.php',
            'app/Views/templates/modal.php',
            'app/Views/pagers/user_pagination.php',
            'app/ThirdParty/myth-auth/src/Views/_message_block.php',
        ];

        foreach ($paths as $path) {
            $source = (string) file_get_contents(APP_ROOT . '/' . $path);
            expectTrue(strpos($source, 'esc(') !== false, $path . ' harus memakai esc().');
        }

        $detail = (string) file_get_contents(APP_ROOT . '/app/Views/admin/detail.php');
        expectTrue(strpos($detail, '<?= $user->username; ?>') === false, 'Username tidak boleh dicetak mentah.');
        expectTrue(strpos($detail, '<?= $user->email; ?>') === false, 'Email tidak boleh dicetak mentah.');

        $pagination = (string) file_get_contents(APP_ROOT . '/app/Views/pagers/user_pagination.php');
        expectTrue(strpos($pagination, "'active\"'") === false && strpos($pagination, 'active"') === false, 'Pagination aktif tidak boleh mengandung kutip sisa.');
        expectTrue(strpos($pagination, 'aria-current="page"') !== false, 'Pagination aktif perlu aria-current="page".');
    }

    public function testRegisterFormUsesValidUsernameFieldAndAutocomplete(): void
    {
        $source = (string) file_get_contents(APP_ROOT . '/app/Views/auth/register.php');
        expectTrue(strpos($source, 'name=" username"') === false, 'Register username tidak boleh diawali spasi.');
        expectTrue(strpos($source, 'name="username"') !== false, 'Register harus mengirim field username.');
        expectTrue(strpos($source, 'autocomplete="username"') !== false, 'Username perlu autocomplete.');
        expectTrue(strpos($source, 'autocomplete="new-password"') !== false, 'Password baru perlu autocomplete new-password.');
    }

    public function testAdminSearchInputsHaveAccessibleNames(): void
    {
        foreach (['gejala', 'penyakit', 'sample', 'decisiontree', 'userlist', 'artikel'] as $view) {
            $source = (string) file_get_contents(APP_ROOT . '/app/Views/admin/' . $view . '.php');
            expectTrue(strpos($source, 'aria-label="Cari') !== false, $view . '.php perlu aria-label pada input pencarian.');
        }
    }

    public function testMiningMutationsUseTransactions(): void
    {
        $source = (string) file_get_contents(APP_ROOT . '/app/Controllers/Mining.php');
        expectTrue(substr_count($source, 'transStart()') === 2, 'mining() dan kosong() perlu memulai transaksi.');
        expectTrue(substr_count($source, 'transComplete()') === 2, 'mining() dan kosong() perlu menyelesaikan transaksi.');
    }
}
