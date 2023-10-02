<?php

namespace Database\Factories;

use App\Models\Segment;
use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class SegmentFactory extends Factory
{
    protected $model = Segment::class;

    public function definition(): array
    {
        $services = Service::all();
        $servicesCount = $services->count() -1;

        return [
            'name' => $this->faker->unique()->randomElement(['Big Data', 'Outsourcing', 'Software', 'Software Engineering', 'Web Development', 'Credenciales bancarias comprometidas', 'Ropa de trabajo', 'Calzado Industrial', 'Seguridad industrial', 'Uniformes para colegio', 'Sudaderas', 'Oficina', 'Textiles', 'Bolsas y maletas', 'Material POP', 'Impresión', 'Display', 'Empaque']),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
            'service_id' => $services[random_int(0, $servicesCount)]->id,
        ];
    }
}
