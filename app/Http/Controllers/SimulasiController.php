<?php

namespace App\Http\Controllers;

use App\Models\FactoryMachine;
use App\Models\FactoryAlarm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SimulasiController extends Controller
{
    /**
     * Session key khusus setiap mesin.
     */
    private function sessionKey(int $machineId): string
    {
        return 'simulasi_machine_' . $machineId;
    }

    /**
     * Inisialisasi simulasi mesin.
     */
    private function init(FactoryMachine $machine): array
    {
        $key = $this->sessionKey($machine->id);

        if (!session()->has($key)) {
            $isRunning = $machine->status === 'in_progress';
            $isAlarm = $machine->status === 'open';

            session([
                $key => [
                    'machine_id'   => $machine->id,
                    'machine_code' => $machine->code,
                    'machine_name' => $machine->name,
                    'location'     => $machine->location,

                    'running' => $isRunning,
                    'alarm'   => $isAlarm,

                    'status' => $isAlarm
                        ? 'ALARM'
                        : ($isRunning ? 'RUNNING' : 'READY'),

                    'production' => 0,
                    'reject'     => 0,
                    'runtime'    => 0,

                    'rpm'         => 0,
                    'speed'       => 0,
                    'temperature' => 28,
                    'pressure'    => 0,
                    'voltage'     => 380,
                    'current'     => 0,

                    'availability' => 100,
                    'performance'  => 0,
                    'quality'      => 100,
                    'oee'          => 0,

                    'alarm_count' => 0,

                    'logs' => [
                        [
                            'time' => now('Asia/Jakarta')->format('H:i:s'),
                            'message' => 'Simulation Ready - ' . $machine->code,
                        ],
                    ],
                ],
            ]);
        }

        return session($key);
    }

    /**
     * Simpan state simulasi.
     */
    private function save(
        FactoryMachine $machine,
        array $data
    ): void {
        session([
            $this->sessionKey($machine->id) => $data,
        ]);
    }

    /**
     * Tambahkan activity log.
     */
    private function addLog(
        array &$data,
        string $message
    ): void {
        $data['logs'][] = [
            'time' => now('Asia/Jakarta')->format('H:i:s'),
            'message' => $message,
        ];

        if (count($data['logs']) > 30) {
            array_shift($data['logs']);
        }
    }

    /**
     * Halaman dashboard simulasi.
     */
    public function index(Request $request)
    {
        $machines = FactoryMachine::query()
            ->orderBy('code')
            ->get();

        $selectedMachine = null;

        if ($request->filled('machine_id')) {
            $selectedMachine = FactoryMachine::find(
                $request->integer('machine_id')
            );
        }

        if (!$selectedMachine) {
            $selectedMachine = $machines->first();
        }

        if ($selectedMachine) {
            $this->init($selectedMachine);
        }

        return view('simulasi.index', compact(
            'machines',
            'selectedMachine'
        ));
    }

    /**
     * Realtime simulation.
     */
    public function realtime(FactoryMachine $machine)
    {
        $machine->refresh();

        $data = $this->init($machine);

        /**
         * Sinkronisasi status alarm database.
         */
        if ($machine->status === 'open') {
            $data['alarm'] = true;
            $data['running'] = false;
            $data['status'] = 'ALARM';
        }

        /**
         * Sinkronisasi status running database.
         */
        if (
            $machine->status === 'in_progress'
            && !$data['alarm']
        ) {
            $data['running'] = true;
            $data['status'] = 'RUNNING';
        }

        /**
         * ENGINE SIMULASI MESIN.
         */
        if (
            $data['running'] === true
            && $data['alarm'] === false
        ) {
            /**
             * Runtime bertambah setiap realtime request.
             */
            $data['runtime']++;

            /**
             * Production simulation.
             */
            $productionIncrement = rand(2, 5);

            $data['production'] += $productionIncrement;

            /**
             * Random reject 4%.
             */
            if (rand(1, 100) <= 4) {
                $data['reject']++;
            }

            /**
             * Sensor simulation.
             */
            $data['rpm'] = rand(1350, 1500);

            $data['speed'] = rand(85, 100);

            $data['temperature'] = rand(42, 68);

            $data['pressure'] = rand(4, 6);

            $data['current'] = rand(15, 22);

            $data['voltage'] = rand(375, 385);

            /**
             * OEE calculation.
             */
            $data['availability'] = rand(96, 100);

            $data['performance'] = $data['speed'];

            $goodProduction = max(
                0,
                $data['production'] - $data['reject']
            );

            if ($data['production'] > 0) {
                $data['quality'] = round(
                    (
                        $goodProduction
                        / $data['production']
                    ) * 100
                );
            }

            $data['oee'] = round(
                (
                    $data['availability']
                    * $data['performance']
                    * $data['quality']
                ) / 10000
            );

            /**
             * Automatic alarm probability 1%.
             */
            if (rand(1, 1000) <= 10) {
                $this->activateAlarm(
                    $machine,
                    $data,
                    'Automatic Simulation Alarm'
                );
            }
        }

        /**
         * Saat mesin tidak berjalan.
         */
        if (
            !$data['running']
            && !$data['alarm']
        ) {
            $data['rpm'] = 0;
            $data['speed'] = 0;
            $data['pressure'] = 0;
            $data['current'] = 0;

            if ($data['temperature'] > 28) {
                $data['temperature']--;
            }
        }

        /**
         * Refresh machine identity.
         */
        $data['machine_id'] = $machine->id;
        $data['machine_code'] = $machine->code;
        $data['machine_name'] = $machine->name;
        $data['location'] = $machine->location;

        $this->save($machine, $data);

        /**
         * JSON dibuat top-level + simulation.
         *
         * Dengan cara ini JavaScript lama maupun baru
         * dapat membaca realtime data.
         */
        return response()->json([
            'success' => true,

            'machine_id' => $machine->id,

            'machine_code' => $machine->code,

            'machine_name' => $machine->name,

            'location' => $machine->location,

            'running' => $data['running'],

            'alarm' => $data['alarm'],

            'status' => $data['status'],

            'production' => $data['production'],

            'reject' => $data['reject'],

            'runtime' => $data['runtime'],

            'rpm' => $data['rpm'],

            'speed' => $data['speed'],

            'temperature' => $data['temperature'],

            'pressure' => $data['pressure'],

            'voltage' => $data['voltage'],

            'current' => $data['current'],

            'availability' => $data['availability'],

            'performance' => $data['performance'],

            'quality' => $data['quality'],

            'oee' => $data['oee'],

            'alarm_count' => $data['alarm_count'],

            'logs' => $data['logs'],

            'machine' => [
                'id' => $machine->id,
                'code' => $machine->code,
                'name' => $machine->name,
                'location' => $machine->location,
                'status' => $machine->fresh()->status,
            ],

            'simulation' => $data,
        ]);
    }

    /**
     * START MACHINE.
     */
    public function start(FactoryMachine $machine)
    {
        $machine->refresh();

        $data = $this->init($machine);

        $activeAlarm = $machine->alarms()
            ->whereIn('status', [
                'open',
                'in_progress',
            ])
            ->latest()
            ->first();

        if (
            $activeAlarm
            || $machine->status === 'open'
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Mesin sedang memiliki alarm aktif.',
            ], 422);
        }

        DB::transaction(function () use ($machine) {
            $machine->update([
                'status' => 'in_progress',
            ]);
        });

        $data['running'] = true;

        $data['alarm'] = false;

        $data['status'] = 'RUNNING';

        $this->addLog(
            $data,
            'Machine Started - ' . $machine->code
        );

        $this->save($machine, $data);

        return response()->json([
            'success' => true,

            'message' => 'Mesin berhasil dijalankan.',

            'status' => 'RUNNING',

            'running' => true,
        ]);
    }

    /**
     * STOP MACHINE.
     */
    public function pause(FactoryMachine $machine)
    {
        $data = $this->init($machine);

        if ($data['alarm']) {
            return response()->json([
                'success' => false,

                'message' =>
                    'Alarm harus di-reset terlebih dahulu.',
            ], 422);
        }

        DB::transaction(function () use ($machine) {
            $machine->update([
                'status' => 'idle',
            ]);
        });

        $data['running'] = false;

        $data['status'] = 'STOP';

        $data['rpm'] = 0;

        $data['speed'] = 0;

        $data['pressure'] = 0;

        $data['current'] = 0;

        $this->addLog(
            $data,
            'Machine Stopped - ' . $machine->code
        );

        $this->save($machine, $data);

        return response()->json([
            'success' => true,

            'message' => 'Mesin berhasil dihentikan.',

            'status' => 'STOP',

            'running' => false,
        ]);
    }

    /**
     * MANUAL ALARM.
     */
    public function alarm(FactoryMachine $machine)
    {
        $data = $this->init($machine);

        if ($data['alarm']) {
            return response()->json([
                'success' => false,

                'message' =>
                    'Alarm mesin sudah aktif.',
            ], 422);
        }

        $this->activateAlarm(
            $machine,
            $data,
            'Manual Simulation Alarm'
        );

        $this->save($machine, $data);

        return response()->json([
            'success' => true,

            'message' =>
                'Alarm berhasil diaktifkan.',

            'status' => 'ALARM',

            'alarm' => true,
        ]);
    }

    /**
     * Aktivasi alarm.
     */
    private function activateAlarm(
        FactoryMachine $machine,
        array &$data,
        string $message
    ): void {
        DB::transaction(
            function () use ($machine) {
                $now = now();

                $machine->update([
                    'status' => 'open',

                    'last_alarm_at' => $now,
                ]);

                FactoryAlarm::create([
                    'factory_machine_id' =>
                        $machine->id,

                    'status' => 'open',

                    'opened_at' => $now,
                ]);
            }
        );

        $data['alarm'] = true;

        $data['running'] = false;

        $data['status'] = 'ALARM';

        $data['rpm'] = 0;

        $data['speed'] = 0;

        $data['pressure'] = 0;

        $data['current'] = 0;

        $data['alarm_count']++;

        $this->addLog(
            $data,
            $message
        );
    }

    /**
     * RESET ALARM.
     */
    public function resetAlarm(
        FactoryMachine $machine
    ) {
        $data = $this->init($machine);

        DB::transaction(
            function () use ($machine) {
                $now = now();

                $alarm = $machine->alarms()
                    ->whereIn('status', [
                        'open',
                        'in_progress',
                    ])
                    ->latest()
                    ->first();

                if ($alarm) {
                    $alarm->update([
                        'status' => 'closed',

                        'closed_at' => $now,
                    ]);
                }

                $machine->update([
                    'status' => 'closed',

                    'last_alarm_at' => $now,
                ]);
            }
        );

        $data['alarm'] = false;

        $data['running'] = false;

        $data['status'] = 'STOP';

        $data['rpm'] = 0;

        $data['speed'] = 0;

        $data['pressure'] = 0;

        $data['current'] = 0;

        $data['temperature'] = 28;

        $this->addLog(
            $data,
            'Alarm Reset - ' . $machine->code
        );

        $this->save($machine, $data);

        return response()->json([
            'success' => true,

            'message' =>
                'Alarm berhasil di-reset.',

            'status' => 'STOP',

            'alarm' => false,
        ]);
    }

    /**
     * RESET SIMULATION.
     */
    public function reset(FactoryMachine $machine)
    {
        $activeAlarm = $machine->alarms()
            ->whereIn('status', [
                'open',
                'in_progress',
            ])
            ->exists();

        if (
            $activeAlarm
            || $machine->status === 'open'
        ) {
            return response()->json([
                'success' => false,

                'message' =>
                    'Reset alarm terlebih dahulu.',
            ], 422);
        }

        $machine->update([
            'status' => 'idle',
        ]);

        session()->forget(
            $this->sessionKey($machine->id)
        );

        $data = $this->init($machine);

        $this->addLog(
            $data,
            'Simulation Reset - ' . $machine->code
        );

        $this->save($machine, $data);

        return response()->json([
            'success' => true,

            'message' =>
                'Simulasi berhasil di-reset.',

            'status' => 'READY',

            'running' => false,
        ]);
    }
}