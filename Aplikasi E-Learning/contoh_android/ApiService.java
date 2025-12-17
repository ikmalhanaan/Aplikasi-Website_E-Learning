package com.example.elearning.api;

import com.google.gson.JsonObject;
import retrofit2.Call;
import retrofit2.http.Body;
import retrofit2.http.GET;
import retrofit2.http.POST;
import retrofit2.http.Query;

public interface ApiService {

    // Endpoint untuk login siswa
    @POST("login_siswa.php")
    Call<JsonObject> loginSiswa(@Body JsonObject loginRequest);

    // Endpoint untuk registrasi siswa
    @POST("register_siswa.php")
    Call<JsonObject> registerSiswa(@Body JsonObject registerRequest);

    // Endpoint untuk mendapatkan materi
    @GET("get_materi.php")
    Call<JsonObject> getMateri(@Query("id_jenjang") int idJenjang);

}
