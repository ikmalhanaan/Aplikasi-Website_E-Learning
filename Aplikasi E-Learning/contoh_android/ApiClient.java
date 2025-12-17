package com.example.elearning.api;

import okhttp3.OkHttpClient;
import okhttp3.logging.HttpLoggingInterceptor;
import retrofit2.Retrofit;
import retrofit2.converter.gson.GsonConverterFactory;

public class ApiClient {

    // !!! PENTING: Ganti dengan IP Address Anda !!!
    // Jalankan 'ipconfig' di CMD untuk mendapatkan alamat IPv4 Anda.
    // Pastikan HP/Emulator dan Komputer terhubung ke jaringan WiFi yang sama.
    private static final String BASE_URL = "http://192.168.1.10/Aplikasi E-Learning/api/";

    private static Retrofit retrofit = null;

    public static Retrofit getClient() {
        if (retrofit == null) {
            // Membuat logging interceptor untuk debugging
            HttpLoggingInterceptor logging = new HttpLoggingInterceptor();
            logging.setLevel(HttpLoggingInterceptor.Level.BODY);

            // Menambahkan interceptor ke OkHttpClient
            OkHttpClient.Builder httpClient = new OkHttpClient.Builder();
            httpClient.addInterceptor(logging);

            // Membangun Retrofit instance
            retrofit = new Retrofit.Builder()
                    .baseUrl(BASE_URL)
                    .addConverterFactory(GsonConverterFactory.create())
                    .client(httpClient.build())
                    .build();
        }
        return retrofit;
    }
}
