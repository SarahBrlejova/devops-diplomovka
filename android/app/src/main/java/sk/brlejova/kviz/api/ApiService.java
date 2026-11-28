package sk.brlejova.kviz.api;

import java.util.List;

import retrofit2.Call;
import retrofit2.http.GET;
import sk.brlejova.kviz.model.Category;

public interface ApiService {

    @GET("api/categories")
    Call<List<Category>> getCategories();
}
