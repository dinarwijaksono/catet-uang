<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\CreateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Service\CategoryService;
use App\Service\UserService;
use Illuminate\Http\JsonResponse;

class CategoryControllerApi extends Controller
{
    protected UserService $userService;
    protected CategoryService $categoryService;

    public function __construct(
        UserService $userService,
        CategoryService $categoryService
    ) {
        $this->userService = $userService;
        $this->categoryService = $categoryService;
    }

    public function create(CreateCategoryRequest $request): ?JsonResponse
    {
        $token = $request->header('api-token');
        $user = $this->userService->findByToken($token);

        $category = $this->categoryService->create($user->id, $request->name, $request->type);

        return response()->json([
            'success' => true,
            'data' => [
                'category' => new CategoryResource($category)
            ]
        ], 201);
    }

    public function getCategory(Request $request): ?JsonResponse
    {
        $token = $request->header('api-token');
        $user = $this->userService->findByToken($token);

        $category = $this->categoryService->findByCode($user->id, $request->code);

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Kategori tidak ditemukan.'
            ], 422);
        }

        return response()->json([
            "success" => true,
            'data' => [
                'category' => new CategoryResource($category)
            ]
        ], 200);
    }

    public function getByType(Request $request): ?JsonResponse
    {
        $token = $request->header('api-token');
        $user = $this->userService->findByToken($token);

        $category = $this->categoryService->getByType($user->id, $request->type);

        return response()->json([
            "success" => true,
            'data' => [
                'category' => CategoryResource::collection($category),
                'category_count' => $category->count()
            ]
        ], 200);
    }

    public function getAll(Request $request)
    {
        $token = $request->header('api-token');
        $user = $this->userService->findByToken($token);

        $category = $this->categoryService->getAll($user->id);

        return response()->json([
            "success" => true,
            'data' => [
                'category' => CategoryResource::collection($category),
                'category_count' => $category->count()
            ]
        ], 200);
    }

    public function delete(Request $request)
    {
        $token = $request->header('api-token');
        $user = $this->userService->findByToken($token);

        $category = $this->categoryService->findByCode($user->id, $request->code);

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Kategori tidak ditemukan.'
            ], 422);
        }

        if ($this->categoryService->checkIsStillUse($user->id, $category->id)) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak bisa menghapus kategori yang masih digunakan.'
            ], 400);
        }

        $this->categoryService->delete($user->id, $request->code);

        return response()->json([], 204);
    }
}
