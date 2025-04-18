<!-- <?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'product_type' => $this->faker->randomElement(['Ichimliklar', 'Sabzavotlar', 'Alkogol', 'Gosht', 'Oziq-ovqat']),
            'name' => $this->faker->word(),
            'price' => $this->faker->randomNumber(4), // Narxni 4 raqamli tasodifiy son sifatida yaratadi
            'description' => $this->faker->sentence(),
            'stock' => $this->faker->randomNumber(2), // Stock miqdori (masalan, 50 yoki 100)
            'unit' => $this->faker->randomElement(['dona', 'kg']), // Tasodifiy "dona" yoki "kg"
        ];
    }
} -->
