<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

Route::get('/test-db', function () {
    try {
        // Check if table exists
        if (!Schema::hasTable('zoom_meetings')) {
            return 'Table zoom_meetings does not exist';
        }

        // Get all columns
        $columns = Schema::getColumnListing('zoom_meetings');
        
        // Get table structure
        $structure = [];
        foreach ($columns as $column) {
            $type = DB::getSchemaBuilder()->getColumnType('zoom_meetings', $column);
            $structure[$column] = $type;
        }

        // Get foreign keys
        $foreignKeys = collect(DB::select(
            "SELECT COLUMN_NAME, REFERENCED_TABLE_NAME, REFERENCED_COLUMN_NAME 
            FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
            WHERE TABLE_NAME = 'zoom_meetings' 
            AND REFERENCED_TABLE_NAME IS NOT NULL"
        ))->map(function($item) {
            return [
                'column' => $item->COLUMN_NAME,
                'references' => $item->REFERENCED_TABLE_NAME . '.' . $item->REFERENCED_COLUMN_NAME
            ];
        });

        return [
            'status' => 'success',
            'table' => 'zoom_meetings',
            'columns' => $structure,
            'foreign_keys' => $foreignKeys,
            'model_fillable' => \App\Models\ZoomMeeting::getFillable(),
            'model_casts' => (new \App\Models\ZoomMeeting())->getCasts()
        ];
    } catch (\Exception $e) {
        return [
            'status' => 'error',
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ];
    }
});
