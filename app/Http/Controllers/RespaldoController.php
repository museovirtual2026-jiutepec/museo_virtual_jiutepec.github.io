<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class RespaldoController extends Controller
{
    // Mostrar la vista de respaldos con métricas de almacenamiento reales
    public function index()
    {
        $databaseName = config('database.connections.mysql.database');
        
        // Calcular tamaño de la base de datos en MB
        $tamanoDb = 0;
        try {
            $row = DB::select("SELECT ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) AS 'size' FROM information_schema.TABLES WHERE table_schema = ?", [$databaseName]);
            $tamanoDb = $row[0]->size ?? 0;
        } catch (\Exception $e) {
            $tamanoDb = 0;
        }

        // Espacio libre y total del disco del servidor en GB
        $espacioTotal = round(disk_total_space("/") / (1024 * 1024 * 1024), 2);
        $espacioLibre = round(disk_free_space("/") / (1024 * 1024 * 1024), 2);

        return view('admin.respaldos.index', compact('tamanoDb', 'espacioTotal', 'espacioLibre'));
    }

    // Generar volcado SQL real y descargarlo sin errores de archivos vacíos
    public function generar()
    {
        $databaseName = config('database.connections.mysql.database');
        $fileName = 'respaldo_' . $databaseName . '_' . date('Y-m-d_H-i-s') . '.sql';
        $filePath = storage_path('app/' . $fileName);

        // Generador robusto de volcado SQL mediante Eloquent (compatible con cualquier servidor sin requerir mysqldump externo)
        $contenidoSql = "-- ==========================================\n";
        $contenidoSql .= "-- Respaldo Oficial Museo Virtual de Jiutepec\n";
        $contenidoSql .= "-- Fecha: " . date('Y-m-d H:i:s') . "\n";
        $contenidoSql .= "-- ==========================================\n\n";
        $contenidoSql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

        $tablas = DB::select('SHOW TABLES');
        foreach ($tablas as $tablaObj) {
            foreach ($tablaObj as $k => $tabla) {
                // Estructura de la tabla
                $createTable = DB::select("SHOW CREATE TABLE `{$tabla}`");
                $sqlCreate = $createTable[0]->{'Create Table'} ?? '';
                $contenidoSql .= "DROP TABLE IF EXISTS `{$tabla}`;\n";
                $contenidoSql .= $sqlCreate . ";\n\n";

                // Datos de la tabla
                $filas = DB::table($tabla)->get();
                foreach ($filas as $fila) {
                    $columnas = array_keys((array)$fila);
                    $valores = array_map(function($val) {
                        if (is_null($val)) return 'NULL';
                        return "'" . addslashes($val) . "'";
                    }, array_values((array)$fila));
                    
                    $contenidoSql .= "INSERT INTO `{$tabla}` (`" . implode('`, `', $columnas) . "`) VALUES (" . implode(', ', $valores) . ");\n";
                }
                $contenidoSql .= "\n";
            }
        }

        $contenidoSql .= "SET FOREIGN_KEY_CHECKS=1;\n";

        File::put($filePath, $contenidoSql);

        return response()->download($filePath)->deleteFileAfterSend(true);
    }

    // Restaurar base de datos a partir de un archivo .sql cargado
    public function restaurar(Request $request)
    {
        $request->validate([
            'archivo_respaldo' => 'required|file|mimes:sql,txt|max:10240', // Máx 10MB
        ]);

        $file = $request->file('archivo_respaldo');
        $sqlContent = file_get_contents($file->getRealPath());

        try {
            DB::unprepared('SET FOREIGN_KEY_CHECKS=0;');
            
            // Ejecutamos las sentencias SQL del respaldo
            // Dividimos por punto y coma de forma segura
            DB::unprepared($sqlContent);
            
            DB::unprepared('SET FOREIGN_KEY_CHECKS=1;');

            return redirect()->route('admin.respaldos.index')->with('success', '¡Sistema restaurado exitosamente desde el archivo de respaldo!');
        } catch (\Exception $e) {
            return redirect()->route('admin.respaldos.index')->with('error', 'Error al restaurar la base de datos: ' . $e->getMessage());
        }
    }
}