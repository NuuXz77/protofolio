<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DatabaseExportController extends Controller
{
    /**
     * Export all database tables as a downloadable SQL file.
     *
     * @return \Symfony\Component\HttpFoundation\StreamedResponse
     */
    public function export()
    {
        // Set execution time limit to high in case database is large
        set_time_limit(300);

        $driver = DB::getDriverName();
        $databaseName = DB::getDatabaseName();
        $filename = 'backup-' . basename($databaseName) . '-' . date('Y-m-d-H-i-s') . '.sql';

        // Retrieve raw tables
        $rawTables = Schema::getTableListing();
        $tables = [];

        foreach ($rawTables as $table) {
            if ($driver === 'sqlite') {
                // Ignore SQLite internal tables
                if (!str_starts_with($table, 'sqlite_')) {
                    $tables[] = $table;
                }
            } else {
                // For MySQL/PostgreSQL, filter out tables from other databases if returned
                if (strpos($table, '.') === false) {
                    $tables[] = $table;
                } elseif (strpos($table, $databaseName . '.') === 0) {
                    // Strip the database prefix
                    $tables[] = substr($table, strlen($databaseName) + 1);
                }
            }
        }

        $response = new StreamedResponse(function () use ($driver, $tables) {
            $handle = fopen('php://output', 'w');
            
            // Write database header
            fwrite($handle, "-- Laravel Database Dump\n");
            fwrite($handle, "-- Driver: " . $driver . "\n");
            fwrite($handle, "-- Generated: " . date('Y-m-d H:i:s') . "\n\n");
            
            if ($driver === 'mysql') {
                fwrite($handle, "SET FOREIGN_KEY_CHECKS=0;\n\n");
            } elseif ($driver === 'sqlite') {
                fwrite($handle, "PRAGMA foreign_keys = OFF;\n\n");
            }

            foreach ($tables as $table) {
                fwrite($handle, "-- --------------------------------------------------------\n");
                fwrite($handle, "-- Table structure for table `{$table}`\n");
                fwrite($handle, "-- --------------------------------------------------------\n\n");

                // Drop table
                fwrite($handle, "DROP TABLE IF EXISTS `{$table}`;\n");

                // Get Create Table Schema
                $createTableSql = '';
                if ($driver === 'sqlite') {
                    $result = DB::select("SELECT sql FROM sqlite_master WHERE type='table' AND name = ?", [$table]);
                    if (!empty($result)) {
                        $createTableSql = $result[0]->sql . ";\n\n";
                    }
                } elseif ($driver === 'mysql') {
                    $result = DB::select("SHOW CREATE TABLE `{$table}`");
                    if (!empty($result)) {
                        $createTableSql = $result[0]->{'Create Table'} . ";\n\n";
                    }
                } else {
                    fwrite($handle, "-- Schema creation not supported for driver: {$driver}\n\n");
                }

                if ($createTableSql) {
                    fwrite($handle, $createTableSql);
                }

                // Dump data
                fwrite($handle, "-- Dumping data for table `{$table}`\n\n");

                // Determine ordering column
                $orderByCol = 'id';
                if (!Schema::hasColumn($table, 'id')) {
                    $columns = Schema::getColumnListing($table);
                    $orderByCol = !empty($columns) ? $columns[0] : null;
                }

                $query = DB::table($table);
                if ($orderByCol) {
                    $query->orderBy($orderByCol);
                }

                $query->chunk(100, function ($rows) use ($handle, $table) {
                    foreach ($rows as $row) {
                        $rowArray = (array) $row;
                        
                        $columns = array_keys($rowArray);
                        $escapedColumns = array_map(function ($col) {
                            return "`{$col}`";
                        }, $columns);

                        $escapedValues = array_map(function ($val) {
                            if (is_null($val)) {
                                return 'NULL';
                            }
                            if (is_bool($val)) {
                                return $val ? '1' : '0';
                            }
                            if (is_numeric($val) && !is_string($val)) {
                                return $val;
                            }
                            // Escape SQL string values
                            $escapedStr = str_replace(
                                ["\\", "\x00", "\n", "\r", "'", '"', "\x1a"],
                                ["\\\\", "\\0", "\\n", "\\r", "\'", '\\"', "\\Z"],
                                $val
                            );
                            return "'{$escapedStr}'";
                        }, array_values($rowArray));

                        $insertSql = "INSERT INTO `{$table}` (" . implode(', ', $escapedColumns) . ") VALUES (" . implode(', ', $escapedValues) . ");\n";
                        fwrite($handle, $insertSql);
                    }
                });

                fwrite($handle, "\n");
            }

            if ($driver === 'mysql') {
                fwrite($handle, "SET FOREIGN_KEY_CHECKS=1;\n");
            } elseif ($driver === 'sqlite') {
                fwrite($handle, "PRAGMA foreign_keys = ON;\n");
            }

            fclose($handle);
        });

        $response->headers->set('Content-Type', 'text/sql');
        $response->headers->set('Content-Disposition', 'attachment; filename="' . $filename . '"');
        $response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', '0');

        return $response;
    }
}
