<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * Menyajikan halaman-halaman tugas/praktikum lama (.php dan .html).
 *
 * File aslinya disimpan utuh di app/Views/praktikum/ dan dipanggil dari
 * halaman Portofolio. Controller ini hanya menjalankannya dan
 * menampilkan hasilnya.
 */
class Praktikum extends BaseController
{
    private const DIR = APPPATH . 'Views/praktikum/';

    public function show(string $page = '')
    {
        $page = basename(rawurldecode($page));

        // Nama file dicocokkan tanpa membedakan huruf besar/kecil
        // (mis. Proses_text.php, proseslogin.php), seperti di Windows.
        $found = null;
        foreach (scandir(self::DIR) as $file) {
            if ($file !== '.' && $file !== '..' && strcasecmp($file, $page) === 0) {
                $found = $file;
                break;
            }
        }

        if ($found === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $this->render(self::DIR . $found);
    }

    private function render(string $path)
    {
        // Dijalankan dalam closure statis agar variabel (mis. $conn dari
        // koneksi.php) tetap satu scope dengan file yang meng-include-nya.
        ob_start();
        (static function (string $__file): void {
            include $__file;
        })($path);
        $output = ob_get_clean();

        // File lama memakai header("Location: ...") untuk redirect; diteruskan
        // sebagai respons 302 supaya tidak ditimpa status 200 milik CodeIgniter.
        foreach (headers_list() as $header) {
            if (stripos($header, 'Location:') === 0) {
                header_remove('Location');

                return $this->response
                    ->setStatusCode(302)
                    ->setHeader('Location', trim(substr($header, 9)));
            }
        }

        return $this->response->setBody((string) $output);
    }
}
