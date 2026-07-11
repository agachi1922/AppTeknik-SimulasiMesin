<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SimulasiController extends Controller
{
    /**
     * Inisialisasi Session Simulasi
     */
    private function init()
    {
        if (!session()->has('simulasi')) {

            session([
                'simulasi' => [

                    // STATUS
                    'running' => false,
                    'alarm' => false,
                    'status' => 'STOP',

                    // PRODUKSI
                    'production' => 0,
                    'reject' => 0,
                    'runtime' => 0,

                    // SENSOR
                    'rpm' => 0,
                    'speed' => 0,
                    'temperature' => 28,
                    'pressure' => 0,
                    'voltage' => 380,
                    'current' => 0,

                    // OEE
                    'availability' => 100,
                    'performance' => 100,
                    'quality' => 100,
                    'oee' => 100,

                    // ALARM
                    'alarm_count' => 0,

                    // LOG
                    'logs' => [
                        [
                            'time' => now()->format('H:i:s'),
                            'message' => 'Simulation Ready'
                        ]
                    ]

                ]
            ]);
        }

        return session('simulasi');
    }

    /**
     * Halaman Simulasi
     */
    public function index()
    {
        $this->init();

        return view('simulasi.index');
    }

    /**
     * Realtime Data
     */
    public function realtime()
    {
        $data = $this->init();

        if ($data['running']) {

            /*
            |--------------------------------------------------------------------------
            | Runtime
            |--------------------------------------------------------------------------
            */

            $data['runtime']++;

            /*
            |--------------------------------------------------------------------------
            | Production
            |--------------------------------------------------------------------------
            */

            $data['production'] += rand(2,5);

            /*
            |--------------------------------------------------------------------------
            | Reject
            |--------------------------------------------------------------------------
            */

            if(rand(1,100)<=4){

                $data['reject']++;

            }

            /*
            |--------------------------------------------------------------------------
            | Sensor
            |--------------------------------------------------------------------------
            */

            $data['rpm'] = rand(1350,1500);

            $data['speed'] = rand(85,100);

            $data['temperature'] = rand(42,68);

            $data['pressure'] = rand(4,6);

            $data['current'] = rand(15,22);

            $data['voltage'] = rand(375,385);

            /*
            |--------------------------------------------------------------------------
            | Availability
            |--------------------------------------------------------------------------
            */

            $data['availability'] = rand(96,100);

            /*
            |--------------------------------------------------------------------------
            | Performance
            |--------------------------------------------------------------------------
            */

            $data['performance'] = $data['speed'];

            /*
            |--------------------------------------------------------------------------
            | Quality
            |--------------------------------------------------------------------------
            */

            $good =
                $data['production'] -
                $data['reject'];

            if($data['production']>0){

                $data['quality'] =
                    round(($good/$data['production'])*100);

            }
                        /*
            |--------------------------------------------------------------------------
            | OEE
            |--------------------------------------------------------------------------
            */

            $data['oee'] = round(
                (
                    $data['availability'] *
                    $data['performance'] *
                    $data['quality']
                ) / 10000
            );

            /*
            |--------------------------------------------------------------------------
            | Dummy Alarm (1%)
            |--------------------------------------------------------------------------
            */

            if (!$data['alarm']) {

                if (rand(1, 1000) <= 10) {

                    $data['alarm'] = true;
                    $data['running'] = false;
                    $data['status'] = 'ALARM';

                    $data['rpm'] = 0;
                    $data['speed'] = 0;
                    $data['pressure'] = 0;
                    $data['current'] = 0;

                    $data['alarm_count']++;

                    $data['logs'][] = [
                        'time' => now()->format('H:i:s'),
                        'message' => 'Machine Alarm'
                    ];

                }

            }

            /*
            |--------------------------------------------------------------------------
            | Batasi Log Maksimal 30
            |--------------------------------------------------------------------------
            */

            if (count($data['logs']) > 30) {

                array_shift($data['logs']);

            }

            /*
            |--------------------------------------------------------------------------
            | Simpan Session
            |--------------------------------------------------------------------------
            */

            session([
                'simulasi' => $data
            ]);

        }

        return response()->json($data);

    }

    /**
     * START MACHINE
     */
    public function start()
    {
        $data = $this->init();

        if ($data['alarm']) {

            return response()->json([
                'success' => false,
                'message' => 'Machine sedang ALARM.'
            ], 422);

        }

        if (!$data['running']) {

            $data['running'] = true;
            $data['status'] = 'RUNNING';

            $data['logs'][] = [
                'time' => now()->format('H:i:s'),
                'message' => 'Machine Started'
            ];

            if (count($data['logs']) > 30) {

                array_shift($data['logs']);

            }

            session([
                'simulasi' => $data
            ]);

        }

        return response()->json([
            'success' => true
        ]);
    }

    /**
     * STOP MACHINE
     */
    public function pause()
    {
        $data = $this->init();

        $data['running'] = false;

        if (!$data['alarm']) {

            $data['status'] = 'STOP';

        }

        $data['rpm'] = 0;
        $data['speed'] = 0;
        $data['pressure'] = 0;
        $data['current'] = 0;

        $data['logs'][] = [
            'time' => now()->format('H:i:s'),
            'message' => 'Machine Stopped'
        ];

        if (count($data['logs']) > 30) {

            array_shift($data['logs']);

        }

        session([
            'simulasi' => $data
        ]);

        return response()->json([
            'success' => true
        ]);
    }
        /**
     * RESET SIMULASI
     */
    public function reset()
    {
        session()->forget('simulasi');

        $this->init();

        $data = session('simulasi');

        $data['logs'][] = [
            'time' => now()->format('H:i:s'),
            'message' => 'Simulation Reset'
        ];

        session([
            'simulasi' => $data
        ]);

        return response()->json([
            'success' => true
        ]);
    }

    /**
     * AKTIFKAN ALARM
     */
    public function alarm()
    {
        $data = $this->init();

        if (!$data['alarm']) {

            $data['alarm'] = true;
            $data['running'] = false;
            $data['status'] = 'ALARM';

            $data['rpm'] = 0;
            $data['speed'] = 0;
            $data['pressure'] = 0;
            $data['current'] = 0;

            $data['alarm_count']++;

            $data['logs'][] = [
                'time' => now()->format('H:i:s'),
                'message' => 'Manual Alarm Activated'
            ];

            if (count($data['logs']) > 30) {

                array_shift($data['logs']);

            }

            session([
                'simulasi' => $data
            ]);

        }

        return response()->json([
            'success' => true
        ]);
    }
        /**
     * RESET ALARM
     */
    public function resetAlarm()
    {
        $data = $this->init();

        $data['alarm'] = false;
        $data['running'] = false;
        $data['status'] = 'STOP';

        $data['rpm'] = 0;
        $data['speed'] = 0;
        $data['pressure'] = 0;
        $data['current'] = 0;
        $data['temperature'] = 28;

        $data['logs'][] = [
            'time' => now()->format('H:i:s'),
            'message' => 'Alarm Reset'
        ];

        if (count($data['logs']) > 30) {
            array_shift($data['logs']);
        }

        session([
            'simulasi' => $data
        ]);

        return response()->json([
            'success' => true
        ]);
    }
}