<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FileResource;
use App\Service\FileUploadService;
use App\Service\TransactionService;
use App\Service\UserService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class UploadFileControllerApi extends Controller
{
    protected UserService $userService;
    protected FileUploadService $fileUploadService;
    protected TransactionService $transactionService;

    protected $storage;

    public function __construct(
        UserService $userService,
        FileUploadService $fileUploadService,
        TransactionService $transactionService
    ) {
        $this->userService = $userService;
        $this->fileUploadService = $fileUploadService;
        $this->transactionService = $transactionService;

        $this->storage = Storage::disk('public');
    }

    public function uploadCsv(Request $request): ?JsonResponse
    {
        $token = $request->header('api-token');
        $user = $this->userService->findByToken($token);

        $validate = Validator::make($request->all(), [
            'file' => 'required|file|max:5120|extensions:csv'
        ]);

        if ($validate->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validate->errors()
            ], 422);
        }

        $file = $this->fileUploadService->create($user->id, $request->file->getClientOriginalName());

        $request->file->storeAs('file_for_import', $file->file_name, 'public');

        return response()->json([
            "success" => true,
            'message' => "File berhasil diupload."
        ], 201);
    }

    public function getAll(Request $request): ?JsonResponse
    {
        $token = $request->header('api-token');
        $user = $this->userService->findByToken($token);

        $file = $this->fileUploadService->getAll($user->id);

        return response()->json([
            "success" => true,
            "data" => [
                "file" => FileResource::collection($file)
            ]
        ], 200);
    }

    public function generatCsv(Request $request, int $fileId)
    {
        $userToken = $request->header('api-token');
        $user = $this->userService->findByToken($userToken);

        $fileUpload = $this->fileUploadService->findById($fileId);
        if (!$fileUpload) {
            return response()->json([
                'success' => false,
                'errors' => ["general" => ["File rusak."]]
            ], 400);
        }

        $path = 'file_for_import/' . $fileUpload->file_name;

        if (!$this->storage->exists($path)) {
            return response()->json([
                'success' => false,
                'errors' => ["general" => ["File rusak."]]
            ], 400);
        }

        if ($fileUpload->is_generate) {
            return response()->json([
                'success' => false,
                'errors' => ["general" => ["File sudah digenerate."]]
            ], 400);
        }

        $transaction = $this->fileUploadService->parseCsvToArray($this->storage->get($path));

        $error = '';
        if (!empty($transaction['errors'])) {
            foreach ($transaction['errors'] as $text) {
                $error .= $text . "; ";
            }

            $error .= '.';

            $this->fileUploadService->update($user->id, $fileUpload->file_name, $error);
        }

        if (empty($transaction['result'])) {
            $this->fileUploadService->update($user->id, $fileUpload->file_name, "isi file kosong");
            return response()->json([
                'success' => false,
                'errors' => ["general" => ["Isi file kosong."]]
            ], 422);
        }

        $this->transactionService->createFromArray($user->id, $transaction['result']);

        if ($error == '') {
            $this->fileUploadService->update($user->id, $fileUpload->file_name, "Generate success");
        }

        return response()->json([
            'success' => true,
            'message' => "File berhasil digenerate."
        ], 200);
    }
}
