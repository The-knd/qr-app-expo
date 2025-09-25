<?php

namespace App\Http\Controllers;

use App\Models\QR;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;


class QRController extends Controller
{

    public $majors =
    [
        "1"=>"Administración de Sistemas Informáticos",
        "2"=>"Ingeniería Eléctrica",
        "3"=>"Ingeniería Electrónica",
        "4"=>"Ingeniería Química",
        "5"=>"Ingeniería Civil",
        "6"=>"Ingeniería Física",
        "7"=>"Ingeniería Industrial",
        "8"=>"Matemáticas",
        "9"=>"Administración de empresas",
        "10"=>"Gestión Cultural y Comunicativa",
        "11"=>"Arquitectura",
        "12"=>"Ciencias de la computación",
        "13"=>"Posgrados",
        "14"=>"Otro"
    ];

    function stripAccents($str) {
        return strtr(utf8_decode($str), utf8_decode('àáâãäçèéêëìíîïñòóôõöùúûüýÿÀÁÂÃÄÇÈÉÊËÌÍÎÏÑÒÓÔÕÖÙÚÛÜÝ'), 'aaaaaceeeeiiiinooooouuuuyyAAAAACEEEEIIIINOOOOOUUUUY');
    }

    public function createQR(Request $request){

        $camposFormulario = [
            'identificationNumber' => 'required|integer|digits_between:6,10',
            'name' => 'required',
            'email' => 'required|email|ends_with:unal.edu.co',
            'major' => 'required|between:1,14',
            'checkPoliticaDatos' => 'accepted'
        ];

        $message = [
            'identificationNumber.required' => 'El número de documento es obligatorio',
            'identificationNumber.digits_between' => 'El número de documento debe tener entre 6 y 10 dígitos',
            'name.required' => 'El nombre del estudiante es obligatorio',
            'email.required' => 'El correo electrónico es obligatorio',
            'major.required' => 'La carrera es obligatoria',
            'email.ends_with' => 'El correo debe ser el institucional',
            'checkPoliticaDatos.accepted' => 'Debe aceptar la política de tratamiento de datos'
        ];

        $this->validate($request, $camposFormulario, $message);


        $major = $this->majors[$request->major];
        $major = $this->stripAccents($major);
        $name = $this->stripAccents($request->name);
        $string = $request->identificationNumber."-".$name."-".$request->email."-".$major;
        $data['qrcode'] = base64_encode(QrCode::format('png')->merge('https://i.imgur.com/rlBmqBe.png', .65, true)->margin(5)->errorCorrection('H')->size(350)->generate($string));
        return view('showQR', compact('data'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\QR  $qR
     * @return \Illuminate\Http\Response
     */
    public function show(QR $qR)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\QR  $qR
     * @return \Illuminate\Http\Response
     */
    public function edit(QR $qR)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\QR  $qR
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, QR $qR)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\QR  $qR
     * @return \Illuminate\Http\Response
     */
    public function destroy(QR $qR)
    {
        //
    }
}
