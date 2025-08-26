<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Car\DeleteRequest;
use App\Http\Requests\Api\Car\IndexRequest;
use App\Http\Requests\Api\Car\ShowRequest;
use App\Http\Requests\Api\Car\StoreRequest;
use App\Http\Requests\Api\Car\UpdateRequest;
use App\Http\Resources\Api\CarModelResource;
use App\Http\Resources\Api\CarResource;
use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index(IndexRequest $request): \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {
        $data = $request->validated();
        return CarResource::collection(Car::query()->where('user_id', $data['user_id'])->paginate(100));
    }

    public function show($car_id, ShowRequest $request): CarResource
    {
        $data = $request->validated();

        // Не используем явную привязку модели, чтобы проверить, принадлежит ли машина пользователю
        $car = Car::query()->where('user_id', $data['user_id'])->findOrFail($car_id);

        return CarResource::make($car);
    }

    public function store(StoreRequest $request): CarResource
    {
        $data = $request->validated();
        $car = Car::query()->create($data);
        return CarResource::make($car);
    }

    public function update(UpdateRequest $request, Car $car)
    {
        $data = $request->validated();

        if((int) $car->user_id !== (int) $data['user_id']) {
            return response()->json([
                'data' => [
                    'message' => 'Нельзя редактировать чужие автомобили.'
                ]
            ]);
        }

        $car->update($data);
        $car->refresh();
        return CarResource::make($car);
    }

    public function destroy($car_id, DeleteRequest $request): \Illuminate\Http\JsonResponse
    {
        $data = $request->validated();
        // Не используем явную привязку модели, чтобы проверить, принадлежит ли машина пользователю
        $car = Car::query()->where('user_id', $data->user_id)->findOrFail($car_id);
        $car->delete();

        return response()->json([
            'data' => [
                'message' => 'Car deleted successfully'
            ]
        ]);
    }
}
