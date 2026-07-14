@extends('layouts.app')

@section('title', 'Dashboard Simulasi Mesin')

@section('content')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-10 space-y-5">

    {{-- HEADER --}}
    <div class="bg-blue-950 text-white rounded-2xl px-6 py-5 shadow">

        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">

            <div>
                <h1 class="text-2xl md:text-3xl font-bold">
                    🚀 Dashboard Simulasi Mesin
                </h1>

                <p class="text-blue-100 text-sm mt-2">
                    Asia Plastik - APP Teknik
                </p>

                <p class="text-blue-200 text-xs mt-1">
                    Integrated Factory Machine Simulation
                </p>
            </div>

            <div class="md:text-right">

                <div
                    id="clock"
                    class="text-2xl md:text-3xl font-bold"
                >
                    00:00:00
                </div>

                <div class="text-blue-100 text-sm">
                    Realtime Monitoring
                </div>

            </div>

        </div>

    </div>


    {{-- PILIH MESIN --}}
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">

        <label
            for="machineSelect"
            class="block font-bold text-slate-900 mb-2"
        >
            🏭 Pilih Mesin Factory
        </label>

        <p class="text-sm text-slate-500 mb-3">
            Pilih mesin pabrik yang akan digunakan pada dashboard simulasi.
        </p>

        @if($machines->count() > 0)

            <select
                id="machineSelect"
                onchange="changeMachine()"
                class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500"
            >

                @foreach($machines as $machine)

                    <option
                        value="{{ $machine->id }}"
                        @selected(
                            $selectedMachine
                            && $selectedMachine->id === $machine->id
                        )
                    >
                        {{ $machine->code }}
                        —
                        {{ $machine->name }}
                    </option>

                @endforeach

            </select>

        @else

            <div class="border border-slate-200 rounded-xl p-5">

                <div class="font-bold text-slate-900">
                    Belum Ada Mesin Factory
                </div>

                <p class="text-sm text-slate-500 mt-2">
                    Tambahkan mesin melalui fitur Machines / Mesin Pabrik terlebih dahulu.
                </p>

                <a
                    href="{{ route('factory.machines.index') }}"
                    class="inline-flex mt-4 bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold px-5 py-2.5 rounded-lg"
                >
                    Buka Mesin Pabrik
                </a>

            </div>

        @endif

    </div>


    @if($selectedMachine)

        {{-- MESIN TERPILIH --}}
        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">

            <div class="flex items-center justify-between gap-4">

                <div>

                    <div class="text-xs text-slate-500 uppercase font-semibold">
                        Mesin Terpilih
                    </div>

                    <div
                        id="machineName"
                        class="text-xl font-bold text-slate-950 mt-1"
                    >
                        {{ $selectedMachine->name }}
                    </div>

                    <div
                        id="machineCode"
                        class="text-sm text-slate-500 mt-1"
                    >
                        {{ $selectedMachine->code }}
                    </div>

                </div>

                <div
                    id="machineBadge"
                    class="px-4 py-2 rounded-full bg-slate-100 text-slate-700 text-xs font-bold"
                >
                    {{ strtoupper($selectedMachine->status ?? 'IDLE') }}
                </div>

            </div>

        </div>


        {{-- MONITORING CARDS --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">

            {{-- STATUS --}}
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">

                <div class="text-xs text-slate-500 font-semibold uppercase">
                    Status
                </div>

                <div
                    id="status"
                    class="text-2xl font-bold text-amber-500 mt-3"
                >
                    READY
                </div>

                <div class="text-xs text-slate-500 mt-2">
                    Machine Status
                </div>

            </div>


            {{-- RPM --}}
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">

                <div class="text-xs text-slate-500 font-semibold uppercase">
                    RPM
                </div>

                <div
                    id="rpm"
                    class="text-2xl font-bold text-slate-950 mt-3"
                >
                    0
                </div>

                <div class="text-xs text-slate-500 mt-2">
                    Rotation Per Minute
                </div>

            </div>


            {{-- TEMPERATURE --}}
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">

                <div class="text-xs text-slate-500 font-semibold uppercase">
                    Temperature
                </div>

                <div
                    id="temperature"
                    class="text-2xl font-bold text-slate-950 mt-3"
                >
                    28 °C
                </div>

                <div class="text-xs text-slate-500 mt-2">
                    Machine Temperature
                </div>

            </div>


            {{-- PRESSURE --}}
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">

                <div class="text-xs text-slate-500 font-semibold uppercase">
                    Pressure
                </div>

                <div
                    id="pressure"
                    class="text-2xl font-bold text-slate-950 mt-3"
                >
                    0 Bar
                </div>

                <div class="text-xs text-slate-500 mt-2">
                    System Pressure
                </div>

            </div>


            {{-- PRODUCTION --}}
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">

                <div class="text-xs text-slate-500 font-semibold uppercase">
                    Production
                </div>

                <div
                    id="production"
                    class="text-2xl font-bold text-slate-950 mt-3"
                >
                    0
                </div>

                <div class="text-xs text-slate-500 mt-2">
                    Total Production
                </div>

            </div>


            {{-- REJECT --}}
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">

                <div class="text-xs text-slate-500 font-semibold uppercase">
                    Reject
                </div>

                <div
                    id="reject"
                    class="text-2xl font-bold text-slate-950 mt-3"
                >
                    0
                </div>

                <div class="text-xs text-slate-500 mt-2">
                    Rejected Product
                </div>

            </div>


            {{-- RUNTIME --}}
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">

                <div class="text-xs text-slate-500 font-semibold uppercase">
                    Runtime
                </div>

                <div
                    id="runtime"
                    class="text-2xl font-bold text-slate-950 mt-3"
                >
                    00:00:00
                </div>

                <div class="text-xs text-slate-500 mt-2">
                    Machine Runtime
                </div>

            </div>


            {{-- OEE --}}
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">

                <div class="text-xs text-slate-500 font-semibold uppercase">
                    OEE
                </div>

                <div
                    id="oee"
                    class="text-2xl font-bold text-slate-950 mt-3"
                >
                    0%
                </div>

                <div class="text-xs text-slate-500 mt-2">
                    Overall Equipment Effectiveness
                </div>

            </div>


            {{-- ALARM --}}
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">

                <div class="text-xs text-slate-500 font-semibold uppercase">
                    Alarm
                </div>

                <div
                    id="alarmStatus"
                    class="text-2xl font-bold text-emerald-600 mt-3"
                >
                    NORMAL
                </div>

                <div class="text-xs text-slate-500 mt-2">
                    Alarm Condition
                </div>

            </div>

        </div>


        {{-- CONTROL PANEL --}}
        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">

            <div class="mb-5">

                <h2 class="text-lg font-bold text-slate-950">
                    🎛 Control Panel
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Kontrol simulasi mesin factory terpilih.
                </p>

            </div>


            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">

                <button
                    id="startButton"
                    type="button"
                    onclick="startMachine()"
                    class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 px-5 rounded-xl transition"
                >
                    ▶ START
                </button>


                <button
                    id="stopButton"
                    type="button"
                    onclick="stopMachine()"
                    class="bg-blue-700 hover:bg-blue-800 text-white font-bold py-3 px-5 rounded-xl transition"
                >
                    ⏸ STOP
                </button>


                <button
                    id="alarmButton"
                    type="button"
                    onclick="alarmMachine()"
                    class="bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-5 rounded-xl transition"
                >
                    🚨 ALARM
                </button>


                <button
                    id="resetButton"
                    type="button"
                    onclick="resetSimulation()"
                    class="bg-slate-800 hover:bg-slate-900 text-white font-bold py-3 px-5 rounded-xl transition"
                >
                    🔄 RESET
                </button>

            </div>


            <button
                id="resetAlarmButton"
                type="button"
                onclick="resetAlarm()"
                class="w-full mt-3 border border-red-300 bg-red-50 hover:bg-red-100 text-red-700 font-bold py-3 px-5 rounded-xl transition"
            >
                ⛔ RESET ALARM
            </button>

        </div>


        {{-- DETAIL SENSOR --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">

                <h2 class="text-lg font-bold text-slate-950 mb-5">
                    📊 Machine Performance
                </h2>


                {{-- RPM BAR --}}
                <div class="mb-6">

                    <div class="flex justify-between text-sm mb-2">

                        <span class="font-semibold">
                            RPM
                        </span>

                        <span id="rpmPercent">
                            0%
                        </span>

                    </div>

                    <div class="w-full h-3 bg-slate-200 rounded-full overflow-hidden">

                        <div
                            id="rpmBar"
                            class="h-full bg-blue-700 rounded-full transition-all duration-500"
                            style="width: 0%"
                        ></div>

                    </div>

                </div>


                {{-- TEMPERATURE BAR --}}
                <div class="mb-6">

                    <div class="flex justify-between text-sm mb-2">

                        <span class="font-semibold">
                            Temperature
                        </span>

                        <span id="temperaturePercent">
                            28%
                        </span>

                    </div>

                    <div class="w-full h-3 bg-slate-200 rounded-full overflow-hidden">

                        <div
                            id="temperatureBar"
                            class="h-full bg-orange-500 rounded-full transition-all duration-500"
                            style="width: 28%"
                        ></div>

                    </div>

                </div>


                {{-- OEE BAR --}}
                <div>

                    <div class="flex justify-between text-sm mb-2">

                        <span class="font-semibold">
                            OEE
                        </span>

                        <span id="oeePercent">
                            0%
                        </span>

                    </div>

                    <div class="w-full h-3 bg-slate-200 rounded-full overflow-hidden">

                        <div
                            id="oeeBar"
                            class="h-full bg-emerald-600 rounded-full transition-all duration-500"
                            style="width: 0%"
                        ></div>

                    </div>

                </div>


                <div class="grid grid-cols-3 gap-3 mt-6">

                    <div class="bg-slate-50 rounded-xl p-4 text-center">

                        <div class="text-xs text-slate-500">
                            Availability
                        </div>

                        <div
                            id="availability"
                            class="font-bold text-xl mt-1"
                        >
                            100%
                        </div>

                    </div>


                    <div class="bg-slate-50 rounded-xl p-4 text-center">

                        <div class="text-xs text-slate-500">
                            Performance
                        </div>

                        <div
                            id="performance"
                            class="font-bold text-xl mt-1"
                        >
                            0%
                        </div>

                    </div>


                    <div class="bg-slate-50 rounded-xl p-4 text-center">

                        <div class="text-xs text-slate-500">
                            Quality
                        </div>

                        <div
                            id="quality"
                            class="font-bold text-xl mt-1"
                        >
                            100%
                        </div>

                    </div>

                </div>

            </div>


            {{-- ACTIVITY LOG --}}
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">

                <h2 class="text-lg font-bold text-slate-950 mb-5">
                    📋 Activity Log
                </h2>

                <div
                    id="activityLog"
                    class="h-80 overflow-y-auto text-sm space-y-2"
                >

                    <div class="text-slate-500">
                        Simulation Ready.
                    </div>

                </div>

            </div>

        </div>

    @endif

</div>


@if($selectedMachine)

<script>

const machineId = {{ $selectedMachine->id }};

const csrfToken = @json(csrf_token());

const simulationBaseUrl = @json(url('/simulasi'));

let realtimeLoading = false;


/*
|--------------------------------------------------------------------------
| ELEMENT
|--------------------------------------------------------------------------
*/

function el(id)
{
    return document.getElementById(id);
}


/*
|--------------------------------------------------------------------------
| CLOCK
|--------------------------------------------------------------------------
*/

function updateClock()
{
    const clock = el("clock");

    if (!clock) {
        return;
    }

    clock.textContent =
        new Date().toLocaleTimeString("id-ID");
}


/*
|--------------------------------------------------------------------------
| FORMAT RUNTIME
|--------------------------------------------------------------------------
*/

function formatRuntime(seconds)
{
    seconds = Number(seconds ?? 0);

    const hours =
        Math.floor(seconds / 3600);

    const minutes =
        Math.floor(
            (seconds % 3600) / 60
        );

    const secs =
        Math.floor(seconds % 60);

    return String(hours).padStart(2, "0")
        + ":"
        + String(minutes).padStart(2, "0")
        + ":"
        + String(secs).padStart(2, "0");
}


/*
|--------------------------------------------------------------------------
| CHANGE MACHINE
|--------------------------------------------------------------------------
*/

function changeMachine()
{
    const select = el("machineSelect");

    if (!select) {
        return;
    }

    const selectedId = select.value;

    if (!selectedId) {
        return;
    }

    const url =
        @json(route('simulasi.index'))
        + "?machine_id="
        + encodeURIComponent(selectedId);

    window.location.href = url;
}


/*
|--------------------------------------------------------------------------
| ACTION URL
|--------------------------------------------------------------------------
*/

function actionUrl(action)
{
    return simulationBaseUrl
        + "/"
        + machineId
        + "/"
        + action;
}


/*
|--------------------------------------------------------------------------
| SEND ACTION
|--------------------------------------------------------------------------
*/

async function sendAction(action)
{
    try {

        setButtonsDisabled(true);

        const response = await fetch(
            actionUrl(action),
            {
                method: "POST",

                headers: {
                    "X-CSRF-TOKEN": csrfToken,
                    "Accept": "application/json",
                    "X-Requested-With": "XMLHttpRequest"
                }
            }
        );

        let result = {};

        try {
            result = await response.json();
        } catch (error) {
            console.error(
                "Response bukan JSON:",
                error
            );
        }

        if (!response.ok) {

            alert(
                result.message
                ?? "Aksi simulasi gagal."
            );

            return false;
        }

        await loadRealtime();

        return true;

    } catch (error) {

        console.error(
            "Simulation action error:",
            error
        );

        alert(
            "Tidak dapat terhubung ke server."
        );

        return false;

    } finally {

        setButtonsDisabled(false);

    }
}


/*
|--------------------------------------------------------------------------
| BUTTON ACTIONS
|--------------------------------------------------------------------------
*/

async function startMachine()
{
    await sendAction("start");
}


async function stopMachine()
{
    await sendAction("pause");
}


async function alarmMachine()
{
    await sendAction("alarm");
}


async function resetAlarm()
{
    await sendAction("reset-alarm");
}


async function resetSimulation()
{
    await sendAction("reset");
}


/*
|--------------------------------------------------------------------------
| BUTTON STATE
|--------------------------------------------------------------------------
*/

function setButtonsDisabled(disabled)
{
    [
        "startButton",
        "stopButton",
        "alarmButton",
        "resetButton",
        "resetAlarmButton"
    ].forEach(function(id) {

        const button = el(id);

        if (button) {
            button.disabled = disabled;
            button.classList.toggle(
                "opacity-50",
                disabled
            );
        }

    });
}


/*
|--------------------------------------------------------------------------
| STATUS
|--------------------------------------------------------------------------
*/

function updateStatus(status)
{
    const statusElement = el("status");

    if (!statusElement) {
        return;
    }

    status =
        String(status ?? "READY")
        .toUpperCase();

    statusElement.textContent = status;

    statusElement.className =
        "text-2xl font-bold mt-3";

    if (status === "RUNNING") {

        statusElement.classList.add(
            "text-emerald-600"
        );

    } else if (status === "ALARM") {

        statusElement.classList.add(
            "text-red-600"
        );

    } else {

        statusElement.classList.add(
            "text-amber-500"
        );

    }
}


/*
|--------------------------------------------------------------------------
| MACHINE BADGE
|--------------------------------------------------------------------------
*/

function updateMachineBadge(data)
{
    const badge = el("machineBadge");

    if (!badge) {
        return;
    }

    const status =
        String(data.status ?? "IDLE")
        .toUpperCase();

    badge.textContent = status;

    badge.className =
        "px-4 py-2 rounded-full text-xs font-bold";

    if (status === "RUNNING") {

        badge.classList.add(
            "bg-emerald-100",
            "text-emerald-700"
        );

    } else if (status === "ALARM") {

        badge.classList.add(
            "bg-red-100",
            "text-red-700"
        );

    } else {

        badge.classList.add(
            "bg-slate-100",
            "text-slate-700"
        );

    }
}


/*
|--------------------------------------------------------------------------
| RENDER LOG
|--------------------------------------------------------------------------
*/

function renderLogs(logs)
{
    const container = el("activityLog");

    if (!container) {
        return;
    }

    container.innerHTML = "";

    if (
        !Array.isArray(logs)
        || logs.length === 0
    ) {

        container.innerHTML =
            '<div class="text-slate-500">'
            + 'Belum ada aktivitas.'
            + '</div>';

        return;
    }

    [...logs]
        .reverse()
        .forEach(function(log) {

            const row =
                document.createElement("div");

            row.className =
                "border-b border-slate-100 pb-2";

            const time =
                document.createElement("span");

            time.className =
                "font-semibold text-blue-700";

            time.textContent =
                "[" + (log.time ?? "-") + "] ";

            const message =
                document.createElement("span");

            message.className =
                "text-slate-700";

            message.textContent =
                log.message ?? "-";

            row.appendChild(time);

            row.appendChild(message);

            container.appendChild(row);

        });
}


/*
|--------------------------------------------------------------------------
| UPDATE PROGRESS BAR
|--------------------------------------------------------------------------
*/

function updateProgressBar(
    barId,
    textId,
    value
)
{
    value = Number(value ?? 0);

    value = Math.max(
        0,
        Math.min(100, value)
    );

    const bar = el(barId);

    const text = el(textId);

    if (bar) {
        bar.style.width = value + "%";
    }

    if (text) {
        text.textContent =
            Math.round(value) + "%";
    }
}


/*
|--------------------------------------------------------------------------
| UPDATE DASHBOARD
|--------------------------------------------------------------------------
*/

function updateDashboard(responseData)
{
    /*
    Controller baru mengirim top-level data.
    Controller lama mengirim data.simulation.

    Kita dukung keduanya.
    */

    const data =
        responseData.simulation
        ?? responseData;


    updateStatus(
        data.status
    );


    if (el("rpm")) {
        el("rpm").textContent =
            Number(data.rpm ?? 0)
            .toLocaleString("id-ID");
    }


    if (el("temperature")) {
        el("temperature").textContent =
            Number(data.temperature ?? 28)
            + " °C";
    }


    if (el("pressure")) {
        el("pressure").textContent =
            Number(data.pressure ?? 0)
            + " Bar";
    }


    if (el("production")) {
        el("production").textContent =
            Number(data.production ?? 0)
            .toLocaleString("id-ID");
    }


    if (el("reject")) {
        el("reject").textContent =
            Number(data.reject ?? 0)
            .toLocaleString("id-ID");
    }


    if (el("runtime")) {
        el("runtime").textContent =
            formatRuntime(
                data.runtime
            );
    }


    if (el("oee")) {
        el("oee").textContent =
            Number(data.oee ?? 0)
            + "%";
    }


    if (el("availability")) {
        el("availability").textContent =
            Number(
                data.availability ?? 0
            )
            + "%";
    }


    if (el("performance")) {
        el("performance").textContent =
            Number(
                data.performance ?? 0
            )
            + "%";
    }


    if (el("quality")) {
        el("quality").textContent =
            Number(data.quality ?? 0)
            + "%";
    }


    /*
    ALARM STATUS
    */

    const alarmElement =
        el("alarmStatus");

    if (alarmElement) {

        if (data.alarm) {

            alarmElement.textContent =
                "ALARM";

            alarmElement.className =
                "text-2xl font-bold text-red-600 mt-3";

        } else {

            alarmElement.textContent =
                "NORMAL";

            alarmElement.className =
                "text-2xl font-bold text-emerald-600 mt-3";

        }

    }


    /*
    MACHINE INFO
    */

    if (el("machineName")) {

        el("machineName").textContent =
            data.machine_name
            ?? responseData.machine?.name
            ?? "-";

    }


    if (el("machineCode")) {

        el("machineCode").textContent =
            data.machine_code
            ?? responseData.machine?.code
            ?? "-";

    }


    /*
    MACHINE BADGE
    */

    updateMachineBadge(data);


    /*
    PROGRESS BAR
    */

    const rpmPercent =
        Math.min(
            100,
            (
                Number(data.rpm ?? 0)
                / 1500
            ) * 100
        );

    updateProgressBar(
        "rpmBar",
        "rpmPercent",
        rpmPercent
    );


    updateProgressBar(
        "temperatureBar",
        "temperaturePercent",
        Number(data.temperature ?? 0)
    );


    updateProgressBar(
        "oeeBar",
        "oeePercent",
        Number(data.oee ?? 0)
    );


    /*
    LOG
    */

    renderLogs(
        data.logs ?? []
    );
}


/*
|--------------------------------------------------------------------------
| LOAD REALTIME
|--------------------------------------------------------------------------
*/

async function loadRealtime()
{
    if (realtimeLoading) {
        return;
    }

    realtimeLoading = true;

    try {

        const response = await fetch(
            actionUrl("realtime"),
            {
                method: "GET",

                headers: {
                    "Accept": "application/json",
                    "X-Requested-With": "XMLHttpRequest"
                },

                cache: "no-store"
            }
        );

        if (!response.ok) {

            console.error(
                "Realtime HTTP Error:",
                response.status
            );

            return;
        }

        const data =
            await response.json();

        updateDashboard(data);

    } catch (error) {

        console.error(
            "Realtime error:",
            error
        );

    } finally {

        realtimeLoading = false;

    }
}


/*
|--------------------------------------------------------------------------
| INITIALIZE
|--------------------------------------------------------------------------
*/

updateClock();

setInterval(
    updateClock,
    1000
);


loadRealtime();


setInterval(
    loadRealtime,
    1000
);

</script>

@endif

@endsection