package sk.brlejova.kviz.api;

import retrofit2.Retrofit;
import retrofit2.converter.gson.GsonConverterFactory;

// vytvori Retrofit, cez ktory sa aplikacia spaja so serverom
public class ApiClient {

    // 10.0.2.2 je v emulatore adresa pocitaca
    private static final String BASE_URL = "http://10.0.2.2:8000/";

    private static ApiService service;

    public static ApiService getService() {
        if (service == null) {
            Retrofit retrofit = new Retrofit.Builder()
                    .baseUrl(BASE_URL)
                    .addConverterFactory(GsonConverterFactory.create())
                    .build();
            service = retrofit.create(ApiService.class);
        }
        return service;
    }
}