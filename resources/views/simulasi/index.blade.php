@extends('layouts.app')
@section('title','Dashboard Simulasi Mesin')
@section('content')
<div class="max-w-7xl mx-auto p-6 space-y-6">
<div class="bg-blue-950 text-white rounded-2xl p-6 shadow">
<div class="flex justify-between items-center">
<div><h1 class="text-4xl font-bold">🚀 Dashboard Simulasi Mesin</h1><p class="text-blue-200">Asia Plastik - APP Teknik</p></div>
<div class="text-right"><div id='clock' class='text-3xl font-bold'></div><div>Dummy Simulation</div></div>
</div></div>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
<div class='bg-white rounded-xl shadow p-5'><div class='text-gray-500'>STATUS</div><div id='status' class='text-3xl font-bold mt-2'>READY</div></div>
<div class='bg-white rounded-xl shadow p-5'><div class='text-gray-500'>RPM</div><div id='rpm' class='text-3xl font-bold mt-2'>0</div></div>
<div class='bg-white rounded-xl shadow p-5'><div class='text-gray-500'>TEMPERATURE</div><div id='temp' class='text-3xl font-bold mt-2'>28 °C</div></div>
<div class='bg-white rounded-xl shadow p-5'><div class='text-gray-500'>PRESSURE</div><div id='pressure' class='text-3xl font-bold mt-2'>0 Bar</div></div>
<div class='bg-white rounded-xl shadow p-5'><div class='text-gray-500'>PRODUCTION</div><div id='prod' class='text-3xl font-bold mt-2'>0</div></div>
<div class='bg-white rounded-xl shadow p-5'><div class='text-gray-500'>REJECT</div><div id='reject' class='text-3xl font-bold mt-2'>0</div></div>
<div class='bg-white rounded-xl shadow p-5'><div class='text-gray-500'>RUNTIME</div><div id='runtime' class='text-3xl font-bold mt-2'>00:00:00</div></div>
<div class='bg-white rounded-xl shadow p-5'><div class='text-gray-500'>OEE</div><div id='oee' class='text-3xl font-bold mt-2'>95 %</div></div>
<div class="bg-white rounded-xl shadow p-5">
    <div class="text-gray-500">
        ALARM
    </div>

    <div id="alarm"
         class="text-3xl font-bold text-green-600 mt-2">

        OFF

    </div>
</div>
</div>

<div class='grid lg:grid-cols-2 gap-6'>
<div class='bg-white rounded-xl shadow p-6'>
<div class="bg-white rounded-xl shadow p-6">

    <h2 class="font-bold text-xl mb-4">
        🎮 Control Panel
    </h2>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">

        <button
            onclick="startSim()"
            class="bg-green-600 hover:bg-green-700 text-white py-3 rounded-xl font-bold transition">

            ▶ START

        </button>

        <button
            onclick="stopSim()"
            class="bg-red-600 hover:bg-red-700 text-white py-3 rounded-xl font-bold transition">

            ■ STOP

        </button>

        <button
            onclick="alarmSim()"
            class="bg-orange-500 hover:bg-orange-600 text-white py-3 rounded-xl font-bold transition">

            ⚠ ALARM

        </button>

        <button
            onclick="resetSim()"
            class="bg-blue-700 hover:bg-blue-800 text-white py-3 rounded-xl font-bold transition">

            ↻ RESET

        </button>

    </div>

    <div class="mt-6">

        <label class="font-semibold">
            RPM
        </label>

        <div class="w-full bg-gray-200 rounded-full h-3 mt-2">

            <div
                id="rpmBar"
                class="bg-blue-700 h-3 rounded-full transition-all duration-500"
                style="width:0%">
            </div>

        </div>

        <label class="font-semibold mt-5 block">
            Temperature
        </label>

        <div class="w-full bg-gray-200 rounded-full h-3 mt-2">

            <div
                id="tempBar"
                class="bg-red-500 h-3 rounded-full transition-all duration-500"
                style="width:28%">
            </div>

        </div>

    </div>

</div>

<div class='bg-white rounded-xl shadow p-6'>
<h2 class='font-bold text-xl mb-3'>📋 Activity Log</h2>
<div id='log' class='h-64 overflow-auto text-sm space-y-1'><div>Simulation Ready...</div></div>
</div>
</div>
</div>

<script>
let run=false,alarm=false,rpm=0,temp=28,pressure=0,prod=0,reject=0,time=0;
function el(x){return document.getElementById(x);}
function log(t){el('log').insertAdjacentHTML('afterbegin','<div>['+new Date().toLocaleTimeString()+'] '+t+'</div>');}
function clock(){el('clock').innerHTML=new Date().toLocaleTimeString('id-ID');}
setInterval(clock,1000);clock();
function startSim(){

    run=true;

    alarm=false;

    el("status").innerHTML="RUNNING";

    el("status").className=
    "text-3xl font-bold text-green-600 mt-2";

    el("alarm").innerHTML="OFF";

    el("alarm").className=
    "text-3xl font-bold text-green-600 mt-2";

    log("Machine Started");

}
function stopSim(){

    run=false;

    el("status").innerHTML="STOP";

    el("status").className=
    "text-3xl font-bold text-yellow-500 mt-2";

    log("Machine Stopped");

}
function alarmSim(){

    run=false;

    alarm=true;

    el("status").innerHTML="ALARM";

    el("status").className=
    "text-3xl font-bold text-red-600 mt-2";

    el("alarm").innerHTML="ON";

    el("alarm").className=
    "text-3xl font-bold text-red-600 mt-2";

    log("Alarm Activated");

}
function resetSim(){

    run=false;

    alarm=false;

    rpm=0;

    temp=28;

    pressure=0;

    prod=0;

    reject=0;

    time=0;

    el("status").innerHTML="READY";

    el("status").className=
    "text-3xl font-bold text-green-600 mt-2";

    el("alarm").innerHTML="OFF";

    el("alarm").className=
    "text-3xl font-bold text-green-600 mt-2";

    update();

    log("Simulation Reset");

}
function fmt(s){let h=Math.floor(s/3600),m=Math.floor((s%3600)/60),ss=s%60;return String(h).padStart(2,'0')+':'+String(m).padStart(2,'0')+':'+String(ss).padStart(2,'0')}
function update(){
el('rpm').innerHTML=Math.round(rpm);
el('temp').innerHTML=temp.toFixed(1)+' °C';
el('pressure').innerHTML=pressure.toFixed(1)+' Bar';
el('prod').innerHTML=prod;
el('reject').innerHTML=reject;
el('runtime').innerHTML=fmt(time);
el('alarm').innerHTML=alarm?'ON':'OFF';
el('oee').innerHTML=(95-Math.min(10,Math.floor(reject/2)))+' %';
el('rpmBar').style.width=(rpm/1200*100)+'%';
el("tempBar").style.width=(temp/100*100)+"%";
}
setInterval(()=>{
if(run){
time++; rpm=Math.min(1200,rpm+Math.random()*50); temp=Math.min(85,temp+0.25); pressure=rpm/180;
if(Math.random()>0.65) prod++;
if(Math.random()>0.985){reject++;log('Reject +1');}
if(temp>=80&&!alarm){alarm=true;run=false;el('status').innerHTML='ALARM';log('Overheat');}
}else{
rpm=Math.max(0,rpm-60); temp=Math.max(28,temp-0.15); pressure=rpm/180;
}
update();
},1000);
update();
</script>
@endsection
