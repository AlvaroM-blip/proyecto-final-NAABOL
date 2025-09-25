<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CodigoPrioritario;
use App\Models\CargoPrioritario;

class PrioritariosSeeder extends Seeder
{
    public function run()
    {
        $codigosPrioridad = [
            // PEGA AQUÍ TUS LISTAS COMPLETAS POR AREA (SSEI, SAT, SMS, MET, CNS, ATC, AIS, AVSEC)
            // Ejemplo mínimo:
            'SSEI' => [
            ['code' => 'NAABOL.SSEI.A3.BA', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.SDP.B1.SA', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.SSEI.A3.CVA', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.SSEI.B1.CVA', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.SSEI.B2.CVA', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.SSEI.A3.DEA', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.SSEI.B1.DEA', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.SSEI.A3.COB', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.SSEI.B1.COB', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.SSEI.A3.ARFF', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.SSEI.B1.ARFF', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.SSEI.A3.COM', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.SSEI.A3.CBF', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.SSEI.A3.SCI', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.SSEI.A3.ORV', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.SSEI.A3.PRIMAP', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
        ],
        'SAT' => [
            ['code' => 'NAABOL.SAT.A3.SA', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.SDP.B1.SA', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.SAT.B2.SA', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.OPS.A2.MEE', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.SAT.A3.OPRA', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.SAT.B1.OPRA', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.SAT.B2.OPRA', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.SAT.A3.OPPA', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.SAT.B1.OPPA', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.SAT.A3.OPPA', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.SAT.A3.OPSAT', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.SAT.B2.OPSAT', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.SAT.B1.OPSAT', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
        ],
        'SMS' => [
            ['code' => 'NAABOL.SMS.A3.ISM', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.SMS.A3.CRM', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.SMS.A2.FFHH', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.SMS.A2.L SMS', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.SMS.B1.L SMS', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.SMS.C.ESMS', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
        ],
        'MET' => [
            ['code' => 'NAABOL.MET.A1.001', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.MET.A2.100', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.MET.A3.200', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.MET.A3.201', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.MET.A3.202', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.MET.B1.300', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.MET.B1.301', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.MET.B1.400', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.MET.B1.401', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
        ],
        'CNS' => [
            ['code' => 'NAABOL.CNS.A1.100', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.CNS.A2.200', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.CNS.A2.500', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.CNS.A3.501', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.CNS.A3.502', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.CNS.A3.503', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.CNS.A3.505', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.CNS.A3.506', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.CNS.A3.507', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.CNS.A3.508', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.CNS.A3.510', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.CNS.A3.511', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.CNS.A3.512', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.CNS.A4.502A', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.CNS.A4.502B', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.CNS.A4.502C', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.CNS.B1.506', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.CNS.B1.507A', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.CNS.B1.507', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
        ],
        'ATC'=> [
            ['code' => 'NAABOL.ATS.A1.001', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.ATS.A2.100', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.ATS.A3.100', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.ATS.A3.201', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.ATS.A3.202', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.ATS.A3.203', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.ATS.A4.301', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.ATS.A4.300', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.ATS.B1.400', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.ATS.B1.401', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.ATS.B3.402', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.ATS.A3.500', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.ATS.A3.501', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.ATS.A3.504', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.ATS.A2.052', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.ATS.A2.053', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.ATS.A2.054', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.ATS.A2.056', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.ATS.A1.055', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
        ],
        'AIS' =>[
            ['code' => 'NAABOL.AIS.A1.001', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.AIS.A2.100', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.AIS.A2.200', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.AIS.A4.300', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.AIS.B1.400', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.AIS.B2.400', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'NAABOL.AIS.C.600', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
        ],
        'AVSEC' => [
            ['code' => 'INI.AVSEC', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'PER.AVSEC', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'INI.RYX', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'PER.RYX', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'INI.SUP', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
            ['code' => 'PER.SUP', 'recurrence_value' => 2, 'recurrence_unit' => 'años'],
        ],
            // ...
        ];

        $cargosPorArea = [
            // PEGA AQUÍ TUS LISTAS DE CARGOS por área
            'AVSEC' => [
        'SUPERVISOR DE SEGURIDAD II',
        'SUPERVISOR DE SEGURIDAD I',
        'OFICIAL DE SEGURIDAD II',
        'OFICIAL DE SEGURIDAD I',
    ],
    'SAT' => [
        'SUPERVISOR SAT',
        'OPERADOR SAT I',
        'OPERADOR SAT II',
        'OPERADOR SAT III',
    ],
    'AIS' => [
        'ARO AIS - AD II',
        'ARO AIS - AD I',
    ],
    'SMS' => [
        'ENCARGADO SMS',
    ],
    // ATC (traduje los cargos que pegaste):
    'ATC' => [
        'ENCARGADO DE TRÁNSITO AÉREO REGIONAL LA PAZ',
        'ENCARGADO DE TRÁNSITO AÉREO REGIONAL COCHABAMBA',
        'ENCARGADO DE TRÁNSITO AÉREO REGIONAL SANTA CRUZ',
        'ENCARGADO DE TRÁNSITO AÉREO REGIONAL BENI',
        'CONTROLADOR DE APROXIMACIÓN II',
        'CONTROLADOR DE APROXIMACIÓN I',
        'CONTROLADOR DE AERÓDROMO II',
        'CONTROLADOR DE AERÓDROMO I',
        'SUPERVISOR APP/TMA REGIONAL LA PAZ',
        'SUPERVISOR APP/TMA REGIONAL COCHABAMBA',
        'SUPERVISOR APP/TMA REGIONAL SANTA CRUZ',
        'SUPERVISOR APP/TMA REGIONAL BENI',
        'OPERADOR DE ESTACIÓN AERONÁUTICA I',
        'OPERADOR DE ESTACIÓN AERONÁUTICA II',
    ],
    // SSEI: ejemplo de cargo que dijiste; añade aquí todos los cargos SSEI que tengas exactos
    'SSEI' => [
        'BOMBERO AERONAUTIVO',
        'BOMBERO COMANDANTE',
        'BOMBERO CAPITÁN II', 
        'BOMBERO CAPITÁN I', 
        'BOMBERO OPERADOR II',
        'BOMBERO OPERADOR I', 
        'BOMBERO II BOMBERO I', 
        'BOMBERO III', 
    ],
    // Otros (vacíos por defecto, puedes completarlos en la UI)
    'MET' => [
        'ENCARGADO DE METEOROLOGIA REGIONAL LA PAZ', 
        'ENCARGADO DE METEOROLOGIA REGIONAL COCHABAMBA',  
        'ENCARGADO DE METEOROLOGIA REGIONAL SANTA CRUZ',  
        'ENCARGADO DE METEOROLOGIA REGIONAL BENI',  
        'OBSERVADOR METEOROLÓGICO II',  
        'OBSERVADOR METEOROLÓGICO I',  
        'OBSERVADOR METEOROLÓGICO III',  
        'PRONOSTICADOR OMA', 
    ],
    'CNS' => [
        'RESPONSABLE DE CNS REGIONAL LA PAZ', 
        'RESPONSABLE DE CNS REGIONAL COCHABAMBA', 
        'RESPONSABLE DE CNS REGIONAL SANTA CRUZ', 
        'RESPONSABLE DE CNS REGIONAL BENI', 
        'ENCARGADO DE COMUNICACIONES AERONÁUTICAS CCAM / AMHS REGIONAL LA PAZ', 
        'ENCARGADO DE NAVEGACIÓN Y VIGILANCIA REGIONAL LA PAZ', 
        'ENCARGADO DE NAVEGACIÓN Y VIGILANCIA REGIONAL COCHABAMBA', 
        'ENCARGADO DE NAVEGACIÓN Y VIGILANCIA REGIONAL SANTA CRUZ', 
        'ENCARGADO DE NAVEGACIÓN Y VIGILANCIA REGIONAL BENI', 
        'ENCARGADO DE TELECOMUNICACIONES Y TELEMÁTICA REGIONAL LA PAZ', 
        'ENCARGADO DE TELECOMUNICACIONES Y TELEMÁTICA REGIONAL COCHABAMBA', 
        'ENCARGADO DE TELECOMUNICACIONES Y TELEMÁTICA REGIONAL SANTA CRUZ', 
        'ENCARGADO DE TELECOMUNICACIONES Y TELEMÁTICA REGIONAL BENI', 
        'TÉCNICO DE NAVEGACIÓN Y VIGILANCIA II', 
        'TÉCNICO DE NAVEGACIÓN Y VIGILANCIA I', 
        'TÉCNICO DE TELECOMUNICACIONES II', 
        'TÉCNICO DE TELECOMUNICACIONES I', 
        'OPERADOR DE COMUNICACIONES AERONÁUTICAS', 
        'SUPERVISOR DE COMUNICACIONES',
    ],
            // ...
        ];

        foreach ($codigosPrioridad as $area => $lista) {
            foreach ($lista as $pos => $item) {
                CodigoPrioritario::updateOrCreate(
                    ['area' => $area, 'code' => $item['code']],
                    [
                        'recurrence_value' => $item['recurrence_value'] ?? 2,
                        'recurrence_unit' => $item['recurrence_unit'] ?? 'años',
                        'position' => $pos,
                        'is_original' => true
                    ]
                );
            }
        }

        foreach ($cargosPorArea as $area => $lista) {
            foreach ($lista as $pos => $cargo) {
                CargoPrioritario::updateOrCreate(
                    ['area' => $area, 'cargo' => $cargo],
                    ['position' => $pos, 'is_original' => true]
                );
            }
        }
    }
}
