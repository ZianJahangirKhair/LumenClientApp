<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostsController extends Controller
{
    /**
     * Mengambil data JSON dari Web Service menggunakan GET request.
     */
    public function getRequestJson(Request $request)
    {
        $url = 'http://localhost:8000/posts';
        $headers = [
            'Accept: application/json',
            'Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0OjgwMDAvYXV0aC9sb2dpbiIsImlhdCI6MTc5NzI4Nzk4NSwiZXhwIjoxNzk3MjkxNTg1LCJuYmYiOjE3OTcyODc5ODUsImp0aSI6IldUTVhXWktRUDlJSW1NVXQiLCJzdWIiOiIxIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.Eo6g9DzGR30JDMdFOVTCZJoArn2lJM1sxw9j6rViRog', // <-- token masuk di sini
        ];

        // Inisialisasi cURL
        $ch = curl_init();

        // Mengembalikan hasil sebagai string, bukan langsung mencetaknya
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        // Mengatur URL tujuan
        curl_setopt($ch, CURLOPT_URL, $url);
        // Mengatur header request
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        // Eksekusi request dan tutup koneksi cURL
        $result = curl_exec($ch);
        curl_close($ch);

        // Decode respon JSON menjadi array asosiatif PHP
        $response = json_decode($result, true);

        return view('posts/getRequestJson', ['results' => $response['data'] ?? []]);

    }

    /**
     * Mengirim data JSON ke Web Service menggunakan POST request.
     */
    public function postRequestJson(Request $request)
    {
        $url = 'http://localhost:8000/posts';
        $headers = [
            'Accept: application/json',
            'Content-Type: application/json',
            'Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0OjgwMDAvYXV0aC9sb2dpbiIsImlhdCI6MTc5NzI4Nzk4NSwiZXhwIjoxNzk3MjkxNTg1LCJuYmYiOjE3OTcyODc5ODUsImp0aSI6IldUTVhXWktRUDlJSW1NVXQiLCJzdWIiOiIxIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.Eo6g9DzGR30JDMdFOVTCZJoArn2lJM1sxw9j6rViRog', // <-- token masuk di sini juga
        ];

        // data diambil dari parameter di URL (dinamis)
        $data = [
            "title"   => $request->input('title'),
            "content" => $request->input('content'),
            "status"  => $request->input('status'),
            "user_id" => $request->input('user_id'),
        ];

        // Ubah array ke string JSON karena menggunakan Content-Type: application/json
        $dataJSON = json_encode($data);

        // Inisialisasi cURL
        $ch = curl_init();

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $dataJSON);

        // Eksekusi request dan tutup koneksi cURL
        $result = curl_exec($ch);
        curl_close($ch);

        // Decode respon JSON menjadi array asosiatif PHP
        $response = json_decode($result, true);

        // Kirim data ke view resources/views/posts/postRequestJson.php
        return view('posts/postRequestJson', ['result' => $response]);
    }
}