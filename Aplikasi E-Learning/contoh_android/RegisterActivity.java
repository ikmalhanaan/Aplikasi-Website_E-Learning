package com.example.elearning;

import android.content.Intent;
import android.os.Bundle;
import android.util.Log;
import android.view.View;
import android.widget.ArrayAdapter;
import android.widget.Button;
import android.widget.Spinner;
import android.widget.TextView;
import android.widget.Toast;

import androidx.appcompat.app.AppCompatActivity;

import com.example.elearning.api.ApiClient;
import com.example.elearning.api.ApiService;
import com.google.android.material.textfield.TextInputEditText;
import com.google.gson.JsonObject;

import org.json.JSONException;
import org.json.JSONObject;

import java.io.IOException;
import java.util.HashMap;

import retrofit2.Call;
import retrofit2.Callback;
import retrofit2.Response;

public class RegisterActivity extends AppCompatActivity {

    private TextInputEditText etNamaLengkap, etUsername, etEmail, etPassword;
    private Spinner spinnerJenjang;
    private Button btnRegister;
    private TextView tvLoginLink;
    
    // Data jenjang (sesuaikan dengan ID di database)
    private final HashMap<String, Integer> jenjangMap = new HashMap<String, Integer>() {{
        put("SD", 1);
        put("SMP", 2);
        put("SMA/SMK", 3);
    }};

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_register);

        // Inisialisasi Views
        etNamaLengkap = findViewById(R.id.et_nama_lengkap);
        etUsername = findViewById(R.id.et_username);
        etEmail = findViewById(R.id.et_email);
        etPassword = findViewById(R.id.et_password);
        spinnerJenjang = findViewById(R.id.spinner_jenjang);
        btnRegister = findViewById(R.id.btn_register);
        tvLoginLink = findViewById(R.id.tv_login_link);

        // Setup Spinner
        String[] jenjangArray = jenjangMap.keySet().toArray(new String[0]);
        ArrayAdapter<String> adapter = new ArrayAdapter<>(this, android.R.layout.simple_spinner_item, jenjangArray);
        adapter.setDropDownViewResource(android.R.layout.simple_spinner_dropdown_item);
        spinnerJenjang.setAdapter(adapter);

        // Event Listener untuk Tombol Register
        btnRegister.setOnClickListener(v -> attemptRegister());

        // Event Listener untuk Link ke Login
        tvLoginLink.setOnClickListener(v -> {
            startActivity(new Intent(RegisterActivity.this, LoginActivity.class));
            finish();
        });
    }

    private void attemptRegister() {
        String nama = etNamaLengkap.getText().toString().trim();
        String username = etUsername.getText().toString().trim();
        String email = etEmail.getText().toString().trim();
        String password = etPassword.getText().toString().trim();
        String selectedJenjangName = spinnerJenjang.getSelectedItem().toString();
        int idJenjang = jenjangMap.get(selectedJenjangName);

        if (nama.isEmpty() || username.isEmpty() || email.isEmpty() || password.isEmpty()) {
            Toast.makeText(this, "Semua kolom harus diisi", Toast.LENGTH_SHORT).show();
            return;
        }

        // Tampilkan loading (misal: ProgressBar)
        
        // Buat JSON object untuk dikirim ke API
        JsonObject requestBody = new JsonObject();
        requestBody.addProperty("nama_lengkap", nama);
        requestBody.addProperty("username", username);
        requestBody.addProperty("email", email);
        requestBody.addProperty("password", password);
        requestBody.addProperty("id_jenjang", idJenjang);

        ApiService apiService = ApiClient.getClient().create(ApiService.class);
        Call<JsonObject> call = apiService.registerSiswa(requestBody);

        call.enqueue(new Callback<JsonObject>() {
            @Override
            public void onResponse(Call<JsonObject> call, Response<JsonObject> response) {
                // Sembunyikan loading
                
                if (response.isSuccessful() && response.body() != null) {
                    JsonObject jsonResponse = response.body();
                    String message = jsonResponse.get("message").getAsString();
                    Toast.makeText(RegisterActivity.this, message, Toast.LENGTH_LONG).show();

                    // Jika sukses, arahkan ke halaman login
                    if (response.code() == 201) {
                        Intent intent = new Intent(RegisterActivity.this, LoginActivity.class);
                        startActivity(intent);
                        finish();
                    }
                } else {
                    // Tangani error response dari server
                    try {
                        String errorBody = response.errorBody().string();
                        JSONObject errorJson = new JSONObject(errorBody);
                        String errorMessage = errorJson.getString("message");
                        Toast.makeText(RegisterActivity.this, errorMessage, Toast.LENGTH_LONG).show();
                    } catch (IOException | JSONException e) {
                        Toast.makeText(RegisterActivity.this, "Gagal memproses response error", Toast.LENGTH_SHORT).show();
                    }
                }
            }

            @Override
            public void onFailure(Call<JsonObject> call, Throwable t) {
                // Sembunyikan loading
                Log.e("RegisterError", "onFailure: " + t.getMessage());
                Toast.makeText(RegisterActivity.this, "Gagal terhubung ke server: " + t.getMessage(), Toast.LENGTH_LONG).show();
            }
        });
    }
}
