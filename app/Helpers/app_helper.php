<?php

use App\Libraries\EnkripsiUrl;
use App\Libraries\XssFilter;

if (! function_exists('enkripsi_url')) {
    /** Pengganti $this->enkripsi_url milik CodeIgniter. */
    function enkripsi_url(): EnkripsiUrl
    {
        return app(EnkripsiUrl::class);
    }
}

if (! function_exists('xss_clean')) {
    /** Pengganti $this->input->post('...', TRUE) milik CodeIgniter. */
    function xss_clean($nilai)
    {
        return $nilai === null ? null : (new XssFilter)->xss_clean($nilai);
    }
}

if (! function_exists('base_url')) {
    /**
     * Pengganti base_url() CodeIgniter. Berbeda dengan url(), garis miring di akhir dipertahankan,
     * karena banyak JavaScript menyambung alamat seperti "{{ base_url('pembelian/hapus/') }}"+id.
     */
    function base_url($uri = ''): string
    {
        return url('/').'/'.ltrim((string) $uri, '/');
    }
}
