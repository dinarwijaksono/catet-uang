<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Service\FileFormatService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FileFormatControllerApi extends Controller
{
    protected FileFormatService $fileFormatService;

    protected $storage;

    public function __construct(FileFormatService $fileFormatService)
    {
        $this->fileFormatService = $fileFormatService;
        $this->storage = Storage::disk('public');
    }

    public function downloadCsv()
    {
        $this->fileFormatService->createFileImport();

        $filePath = $this->storage->path('format_import/file_format_for_import.csv');

        return response()->download($filePath, 'file format.csv', [
            'Content-Type' => 'text/csv'
        ]);
    }
}
