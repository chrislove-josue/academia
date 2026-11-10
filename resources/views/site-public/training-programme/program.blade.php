<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title></title>
    <style>
        td {
            border: none !important;
        }

        .pro table {
            display: inline-table
        }

        a {
            text-decoration: none !important;
        }

        /* .paragraph {
        overflow-wrap: break-word;
    } */
        @media (max-width: 668px) {
            body {
                width: 100%;
            }

            .ro {
                width: 100%;
            }

            .rl-1 {
                background-color: #ffffff !important;
                padding-bottom: 20px !important;
                padding-left: 15px !important;
                padding-right: 15px !important;
                padding-top: 20px !important;
            }

            .nom-p {
                border-style: solid !important;
                margin: 0 auto 0 0 !important;
                margin-bottom: 0px !important;
                margin-top: 0px !important;
                width: 100% !important;
            }
        }

        @media (max-width: 992px) {
            body {
                width: 100%;
            }

            .ro {
                width: 100%;

            }

        }
    </style>
</head>

<body style="margin: 0; padding: 0;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%">
        <tbody>
            <tr>
                <td class="rl-1">
                    <table>
                        <tbody>
                            <tr>
                                <td>
                                    <table class="ro" border="0" cellspacing="0" cellpadding="0" width="100%"
                                        style="table-layout:fixed; width:100%">
                                        <tbody>
                                            <tr>
                                                <td align="center" ; valign="top"
                                                    style="font-size: 13px; line-height: 1.15; padding-bottom: 15px; padding-top: 15px; text-align: center;">
                                                    <p style="margin: 0">
                                                        <a href="{{ route('root_program', 'p=' . $program->token) }}"
                                                            titre="visualiser dans le navigateur" target="_blank"
                                                            style="text-decoration: none">
                                                            <span
                                                                style="color: #253036; font-family: Verdana, geneva, sans-serif; font-size: 14px;"><u>Visualiser
                                                                    dans votre navigateur</u></span>
                                                        </a>
                                                    </p>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                            <tr>
                                <td style="padding: 10px 0 30px 0;">
                                    <table class="ro" align="center" border="0" cellpadding="0" cellspacing="0"
                                        width="800" style="border: 1px solid #cccccc; border-collapse: collapse;">
                                        <tr>
                                            <td align="center" bgcolor="#ffffff"
                                                style="color: #153643; font-size: 28px; font-weight: bold; font-family: Arial, sans-serif;">
                                                <img src="{{ asset('img/Img formation pro 2.jpg') }}" alt="image"
                                                    width="668" style="display: block; width: 100%;" />
                                            </td>
                                        </tr>
                                        <tr>
                                            <td bgcolor="#ffffff" style="padding: 40px 0px">
                                                <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                                    <tr>
                                                        <td>
                                                            <table cellpadding="0" cellspacing="0" width="100%"
                                                                style="border:none;">
                                                                <tr>
                                                                    <td
                                                                        style="color: #253036; font-family: Arial, sans-serif; border: none !important;">
                                                                        <h4
                                                                            style="color: #E562150; text-align:center; font-size: 24px; margin-bottom: 10px;">
                                                                            {{ $program ? $program->label : $label_2 }}
                                                                        </h4>
                                                                    </td>
                                                                </tr>
                                                            </table>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="align: center">
                                                            <table border="0" cellspacing="0" cellpadding="0"
                                                                width="100%">
                                                                <tbody>
                                                                    <tr>
                                                                        <td
                                                                            style="background-color: #ffffff; padding-bottom: 20px; padding-top: 20px;">
                                                                            <table border="0" cellspacing="0"
                                                                                cellpadding="0" width="100%">
                                                                                <tbody>
                                                                                    <tr>
                                                                                        @php
                                                                                            $j = 0;
                                                                                            $counter = $shedules->count();
                                                                                        @endphp
                                                                                        @foreach ($shedules as $shedule)
                                                                                            {{-- @while ($j < $counter) --}}
                                                                                            @if ($j % 3 == 0)
                                                                                    </tr>
                                                                                    @if ($j == 6)
                                                                                        <tr>
                                                                                            <td colspan="3">
                                                                                                <table border="0"
                                                                                                    cellspacing="0"
                                                                                                    cellpadding="0"
                                                                                                    width="100%">
                                                                                                    <tbody>
                                                                                                        {{-- debut deuxième
                                                                                                    bande --}}
                                                                                                        <tr>
                                                                                                            <td
                                                                                                                align="center">
                                                                                                                <table
                                                                                                                    border="0"
                                                                                                                    cellspacing="0"
                                                                                                                    cellpadding="0"
                                                                                                                    width="100%"
                                                                                                                    style="table-layout: fixed; width: 100%;">
                                                                                                                    <tbody>
                                                                                                                        <tr>
                                                                                                                            <td
                                                                                                                                style=" padding: 20px 0px;">
                                                                                                                                <table
                                                                                                                                    border="0"
                                                                                                                                    cellspacing="0"
                                                                                                                                    cellpadding="0"
                                                                                                                                    width="100%"
                                                                                                                                    style="table-layout:">
                                                                                                                                    <tbody>
                                                                                                                                        <tr>
                                                                                                                                            <td valign="top"
                                                                                                                                                style="padding-left: 15px; padding-right: 15px;">
                                                                                                                                                <img src="https://training.technodatasolutions.bj/img/formation.jpg"
                                                                                                                                                    alt="Formation"
                                                                                                                                                    height="165px"
                                                                                                                                                    style="display: block; width: 100%;" />

                                                                                                                                            </td>
                                                                                                                                        </tr>
                                                                                                                                    </tbody>
                                                                                                                                </table>
                                                                                                                            </td>
                                                                                                                        </tr>
                                                                                                                    </tbody>
                                                                                                                </table>
                                                                                                            </td>
                                                                                                        </tr>
                                                                                                    </tbody>
                                                                                                </table>
                                                                                            </td>
                                                                                        </tr>
                                                                                    @endif
                                                                                    <tr>
                                                                                        @endif
                                                                                        <th width="33.33%"
                                                                                            valign="top"
                                                                                            style="padding : 15px">
                                                                                            <table border="0"
                                                                                                cellspacing="0"
                                                                                                cellpadding="0"
                                                                                                width="100%">
                                                                                                <tr>
                                                                                                    <td valign="top">
                                                                                                        <table
                                                                                                            class="table table-light">
                                                                                                            <tbody>
                                                                                                                <tr>
                                                                                                                    @php
                                                                                                                        $image = select_image(
                                                                                                                            $shedule->image_id,
                                                                                                                        )
                                                                                                                            ? select_image(
                                                                                                                                $shedule->image_id,
                                                                                                                            )
                                                                                                                                ->filename
                                                                                                                            : '';
                                                                                                                        $asset =
                                                                                                                            $image !=
                                                                                                                            ''
                                                                                                                                ? asset(
                                                                                                                                    image_path_session_ouverte() .
                                                                                                                                        $image,
                                                                                                                                )
                                                                                                                                : asset(
                                                                                                                                    'img/formations.jpg',
                                                                                                                                );
                                                                                                                    @endphp
                                                                                                                    <td> <img
                                                                                                                            src="{{ $asset }}"
                                                                                                                            alt=""
                                                                                                                            width="100%"
                                                                                                                            height="150"
                                                                                                                            style="display: block;" />
                                                                                                                    </td>
                                                                                                                </tr>
                                                                                                            </tbody>
                                                                                                        </table>
                                                                                                    </td>
                                                                                                </tr>
                                                                                                <tr>
                                                                                                    <td valign="top"
                                                                                                        style="padding : 10px 0px">
                                                                                                        <table
                                                                                                            class="nom-p"
                                                                                                            border="0"
                                                                                                            cellspacing="0"
                                                                                                            cellpadding="0"
                                                                                                            style="table-layout: fixed; width: 203px;">
                                                                                                            <tbody>
                                                                                                                <tr>
                                                                                                                    <td>
                                                                                                                        <p><a href=""
                                                                                                                                style="color:black;">{{ $shedule->formation->nom }}
                                                                                                                            </a>
                                                                                                                        </p>
                                                                                                                    </td>
                                                                                                                </tr>
                                                                                                            </tbody>
                                                                                                        </table>
                                                                                                    </td>
                                                                                                </tr>
                                                                                                <tr>
                                                                                                    <td valign="top"
                                                                                                        style="">
                                                                                                        <table
                                                                                                            border="0"
                                                                                                            cellspacing="0"
                                                                                                            cellpadding="0"
                                                                                                            style="table-layout: fixed; width: 203px;">
                                                                                                            <tbody>
                                                                                                                <tr>
                                                                                                                    <td>
                                                                                                                        <?php
                                                                                                                        $formatted_dt1 = Carbon\Carbon::parse($shedule->date_debut);
                                                                                                                        
                                                                                                                        $formatted_dt2 = Carbon\Carbon::parse($shedule->date_fin);
                                                                                                                        
                                                                                                                        $date_diff = 1 + $formatted_dt1->diffInDays($formatted_dt2);
                                                                                                                        
                                                                                                                        ?>
                                                                                                                        <p
                                                                                                                            style="margin: 0; color: #253036;">
                                                                                                                            {{ Carbon\Carbon::parse($shedule->date_debut)->translatedFormat(
                                                                                                                                'd' .
                                                                                                                                    '
                                                                                                                                                                                                                                                                                                                                                                                    ' .
                                                                                                                                    'M',
                                                                                                                            ) .
                                                                                                                                "
                                                                                                                                                                                                                                                                                                                                                                                    -
                                                                                                                                                                                                                                                                                                                                                                                    " .
                                                                                                                                $date_diff .
                                                                                                                                '
                                                                                                                                                                                                                                                                                                                                                                                    ' .
                                                                                                                                'jours' }}
                                                                                                                            {{ Str::lower($shedule->certification) == 'oui'
                                                                                                                                ? "
                                                                                                                                                                                                                                                                                                                                                                                    -
                                                                                                                                                                                                                                                                                                                                                                                    certification"
                                                                                                                                : '' }}
                                                                                                                            {{--
                                                                                                                            {{
                                                                                                                            Carbon\Carbon::parse($shedule->date_debut)->translatedFormat('dM')
                                                                                                                            "
                                                                                                                            -
                                                                                                                            "
                                                                                                                            .
                                                                                                                            Carbon\Carbon::parse($shedule->date_fin)->translatedFormat('dMY')
                                                                                                                            }}
                                                                                                                            {{
                                                                                                                            Str::lower($shedule->certification)
                                                                                                                            ==
                                                                                                                            "oui"
                                                                                                                            ?
                                                                                                                            "
                                                                                                                            -
                                                                                                                            certification"
                                                                                                                            :
                                                                                                                            ""
                                                                                                                            }}
                                                                                                                            --}}
                                                                                                                        </p>
                                                                                                                    </td>
                                                                                                                </tr>
                                                                                                            </tbody>
                                                                                                        </table>
                                                                                                    </td>
                                                                                                </tr>
                                                                                                <tr>
                                                                                                    <td valign="top"
                                                                                                        style="padding-bottom: 10px; padding-top: 10px; text-align: left;">
                                                                                                        <table
                                                                                                            border="0"
                                                                                                            cellspacing="0"
                                                                                                            cellpadding="0"
                                                                                                            style="table-layout: fixed; width: 203px;">
                                                                                                            <tbody>
                                                                                                                <tr>
                                                                                                                    <td
                                                                                                                        style="font-size: 20px;">
                                                                                                                        <a href="{{ route('root_show_session_ouverte', [$shedule->id, $shedule->formation->slug]) }}"
                                                                                                                            style="padding-left: 60px;">
                                                                                                                            <button
                                                                                                                                class="btn btn-secondary"
                                                                                                                                style="padding: 5px;">
                                                                                                                                Voir
                                                                                                                                le
                                                                                                                                programme
                                                                                                                            </button>
                                                                                                                        </a>
                                                                                                                    </td>
                                                                                                                </tr>
                                                                                                            </tbody>
                                                                                                        </table>
                                                                                                    </td>
                                                                                                </tr>
                                                                                            </table>
                                                                                        </th>
                                                                                        @php
                                                                                            $j++;
                                                                                        @endphp
                                                                                        {{-- @endwhile --}}
                                                                                        @endforeach
                                                                                        @if ($counter % 3 == 1 || $counter % 3 == 2)
                                                                                            <th width="33.33%"
                                                                                                valign="top"
                                                                                                style="padding : 15px">
                                                                                                <table border="0"
                                                                                                    cellspacing="0"
                                                                                                    cellpadding="0"
                                                                                                    width="100%">
                                                                                                    <tr>
                                                                                                        <td
                                                                                                            valign="top">
                                                                                                            <table
                                                                                                                class="table table-light"
                                                                                                                style="background-color:#dbe1db;">
                                                                                                                <tbody>
                                                                                                                    <tr>
                                                                                                                        @php
                                                                                                                            $image = select_image(
                                                                                                                                $shedule->image_id,
                                                                                                                            )
                                                                                                                                ? select_image(
                                                                                                                                    $shedule->image_id,
                                                                                                                                )
                                                                                                                                    ->filename
                                                                                                                                : '';
                                                                                                                            $asset =
                                                                                                                                $image !=
                                                                                                                                ''
                                                                                                                                    ? asset(
                                                                                                                                        image_path_session_ouverte() .
                                                                                                                                            $image,
                                                                                                                                    )
                                                                                                                                    : asset(
                                                                                                                                        'img/formations.jpg',
                                                                                                                                    );
                                                                                                                        @endphp
                                                                                                                        <td> <img
                                                                                                                                src="{{ $asset }}"
                                                                                                                                alt=""
                                                                                                                                width="100%"
                                                                                                                                height="150"
                                                                                                                                style="display: block;" />
                                                                                                                        </td>
                                                                                                                    </tr>
                                                                                                                    <tr>
                                                                                                                        <td valign="top"
                                                                                                                            style="padding : 10px 0px">
                                                                                                                            <table
                                                                                                                                class="nom-p"
                                                                                                                                border="0"
                                                                                                                                cellspacing="0"
                                                                                                                                cellpadding="0"
                                                                                                                                style="table-layout: fixed; width: 203px;">
                                                                                                                                <tbody>
                                                                                                                                    <tr>
                                                                                                                                        <td>
                                                                                                                                            <p
                                                                                                                                                style="text-align: center; font-size:24px">
                                                                                                                                                <a href=""
                                                                                                                                                    style="color:black;">Découvrez
                                                                                                                                                </a>
                                                                                                                                            </p>
                                                                                                                                        </td>
                                                                                                                                    </tr>
                                                                                                                                </tbody>
                                                                                                                            </table>
                                                                                                                        </td>
                                                                                                                    </tr>
                                                                                                                    <tr>
                                                                                                                        <td valign="top"
                                                                                                                            style="">
                                                                                                                            <table
                                                                                                                                border="0"
                                                                                                                                cellspacing="0"
                                                                                                                                cellpadding="0"
                                                                                                                                style="table-layout: fixed; width: 203px;">
                                                                                                                                <tbody>
                                                                                                                                    <tr>
                                                                                                                                        <td>
                                                                                                                                            <p
                                                                                                                                                style="margin: 0; color:black; text-align:center">
                                                                                                                                                toutes
                                                                                                                                                nos
                                                                                                                                                sessions
                                                                                                                                            </p>
                                                                                                                                        </td>
                                                                                                                                    </tr>
                                                                                                                                </tbody>
                                                                                                                            </table>
                                                                                                                        </td>
                                                                                                                    </tr>
                                                                                                                    <tr>
                                                                                                                        <td valign="top"
                                                                                                                            style="padding-bottom: 10px; padding-top: 10px; text-align: left;">
                                                                                                                            <table
                                                                                                                                border="0"
                                                                                                                                cellspacing="0"
                                                                                                                                cellpadding="0"
                                                                                                                                style="table-layout: fixed; width: 203px;">
                                                                                                                                <tbody>
                                                                                                                                    <tr>
                                                                                                                                        <td
                                                                                                                                            style="font-size: 20px;">
                                                                                                                                            <a href="{{ route('root_index_session_ouverte') }}"
                                                                                                                                                style="padding-left: 60px;">
                                                                                                                                                <button
                                                                                                                                                    class="btn btn-secondary"
                                                                                                                                                    style="padding: 5px;">
                                                                                                                                                    En
                                                                                                                                                    savoir
                                                                                                                                                    plus
                                                                                                                                                </button>
                                                                                                                                            </a>
                                                                                                                                        </td>
                                                                                                                                    </tr>
                                                                                                                                </tbody>
                                                                                                                            </table>
                                                                                                                        </td>
                                                                                                                    </tr>
                                                                                                                </tbody>
                                                                                                            </table>
                                                                                                        </td>
                                                                                                    </tr>
                                                                                                </table>
                                                                                            </th>
                                                                                        @endif
                                                                                        @if ($counter % 3 == 1)
                                                                                            <th width="33.33%"
                                                                                                valign="top"
                                                                                                style="padding : 15px">
                                                                                                <table border="0"
                                                                                                    cellspacing="0"
                                                                                                    cellpadding="0"
                                                                                                    width="100%">
                                                                                                    <tr>
                                                                                                        <td
                                                                                                            valign="top">
                                                                                                            <table
                                                                                                                class="table table-light"
                                                                                                                style="background-color:#dbe1db;">
                                                                                                                <tbody>
                                                                                                                    <tr>
                                                                                                                        @php
                                                                                                                            $image = select_image(
                                                                                                                                $shedule->image_id,
                                                                                                                            )
                                                                                                                                ? select_image(
                                                                                                                                    $shedule->image_id,
                                                                                                                                )
                                                                                                                                    ->filename
                                                                                                                                : '';
                                                                                                                            $asset =
                                                                                                                                $image !=
                                                                                                                                ''
                                                                                                                                    ? asset(
                                                                                                                                        image_path_session_ouverte() .
                                                                                                                                            $image,
                                                                                                                                    )
                                                                                                                                    : asset(
                                                                                                                                        'img/formations.jpg',
                                                                                                                                    );
                                                                                                                        @endphp
                                                                                                                        <td> <img
                                                                                                                                src="{{ $asset }}"
                                                                                                                                alt=""
                                                                                                                                width="100%"
                                                                                                                                height="150"
                                                                                                                                style="display: block;" />
                                                                                                                        </td>
                                                                                                                    </tr>
                                                                                                                    <tr>
                                                                                                                        <td valign="top"
                                                                                                                            style="padding : 10px 0px">
                                                                                                                            <table
                                                                                                                                class="nom-p"
                                                                                                                                border="0"
                                                                                                                                cellspacing="0"
                                                                                                                                cellpadding="0"
                                                                                                                                style="table-layout: fixed; width: 203px;">
                                                                                                                                <tbody>
                                                                                                                                    <tr>
                                                                                                                                        <td>
                                                                                                                                            <p
                                                                                                                                                style="text-align: center; font-size:24px">
                                                                                                                                                <a href=""
                                                                                                                                                    style="color:black;">Découvrez
                                                                                                                                                </a>
                                                                                                                                            </p>
                                                                                                                                        </td>
                                                                                                                                    </tr>
                                                                                                                                </tbody>
                                                                                                                            </table>
                                                                                                                        </td>
                                                                                                                    </tr>
                                                                                                                    <tr>
                                                                                                                        <td valign="top"
                                                                                                                            style="">
                                                                                                                            <table
                                                                                                                                border="0"
                                                                                                                                cellspacing="0"
                                                                                                                                cellpadding="0"
                                                                                                                                style="table-layout: fixed; width: 203px;">
                                                                                                                                <tbody>
                                                                                                                                    <tr>
                                                                                                                                        <td>
                                                                                                                                            <p
                                                                                                                                                style="margin: 0; color:black; text-align:center">
                                                                                                                                                nos
                                                                                                                                                autres
                                                                                                                                                services
                                                                                                                                            </p>
                                                                                                                                        </td>
                                                                                                                                    </tr>
                                                                                                                                </tbody>
                                                                                                                            </table>
                                                                                                                        </td>
                                                                                                                    </tr>
                                                                                                                    <tr>
                                                                                                                        <td valign="top"
                                                                                                                            style="padding-bottom: 10px; padding-top: 10px; text-align: left;">
                                                                                                                            <table
                                                                                                                                border="0"
                                                                                                                                cellspacing="0"
                                                                                                                                cellpadding="0"
                                                                                                                                style="table-layout: fixed; width: 203px;">
                                                                                                                                <tbody>
                                                                                                                                    <tr>
                                                                                                                                        <td
                                                                                                                                            style="font-size: 20px;">
                                                                                                                                            <a href="https://technodatasolutions.bj"
                                                                                                                                                style="padding-left: 60px;">
                                                                                                                                                <button
                                                                                                                                                    class="btn btn-secondary"
                                                                                                                                                    style="padding: 5px;">
                                                                                                                                                    En
                                                                                                                                                    savoir
                                                                                                                                                    plus
                                                                                                                                                </button>
                                                                                                                                            </a>
                                                                                                                                        </td>
                                                                                                                                    </tr>
                                                                                                                                </tbody>
                                                                                                                            </table>
                                                                                                                        </td>
                                                                                                                    </tr>
                                                                                                                </tbody>
                                                                                                            </table>
                                                                                                        </td>
                                                                                                    </tr>
                                                                                                </table>
                                                                                            </th>
                                                                                        @endif
                                                                                    </tr>
                                                                                </tbody>
                                                                            </table>
                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </td>
                                                    </tr>
                                                    {{-- 3e bande --}}
                                                    <tr>
                                                        <td align="center">
                                                            <table border="0" cellspacing="0" cellpadding="0"
                                                                width="100%"
                                                                style="table-layout: fixed; width: 100%;">
                                                                <tbody>
                                                                    <tr>
                                                                        <td style=" padding-top: 20px;">
                                                                            <table border="0" cellspacing="0"
                                                                                cellpadding="0" width="100%"
                                                                                style="table-layout:">
                                                                                <tbody>
                                                                                    <tr>
                                                                                        <td valign="top"
                                                                                            style="padding-left: 15px; padding-right: 15px;">
                                                                                            <img src="{{ asset('img/Img pro 4.jpg') }}"
                                                                                                alt="Formation"
                                                                                                height="165px"
                                                                                                style="display: block; width: 100%;" />

                                                                                        </td>
                                                                                    </tr>
                                                                                </tbody>
                                                                            </table>

                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>

                                                        </td>
                                                    </tr>

                                                    {{-- <tr style="margin-top: 10px">
                                                        <td style="font-weight: normal;">
                                                            <table border="0" cellpadding="0" cellspacing="0"
                                                                width="100%" style="margin-top: 30px">
                                                                <tr>
                                                                    <td width="260" valign="top">
                                                                        <table border="0" cellpadding="0"
                                                                            cellspacing="0" width="100%">
                                                                            <tr>
                                                                                <td
                                                                                    style="padding-left: 15px; padding-right: 15px;">
                                                                                    <img src="{{ asset('img/formations.jpg') }}"
                                                                                        alt="" width="100%"
                                                                                        height="150"
                                                                                        style="display: block;" />
                                                                                </td>
                                                                                <td style="color: #153643;">
                                                                                    <p class="card-text">
                                                                                        <a href=""
                                                                                            style="color:black;">Domaine
                                                                                            de formation
                                                                                        </a>
                                                                                    </p>
                                                                                    <p style="color: #253036;">Sécurité
                                                                                        Défensive
                                                                                    </p>
                                                                                    <a
                                                                                        href="{{ route('root_formations') }}">
                                                                                        <button
                                                                                            class="btn btn-secondary"
                                                                                            style="padding: 3px; background-color: #05b17a; color:white;">En
                                                                                            savoir
                                                                                            plus</button>
                                                                                    </a>
                                                                                </td>
                                                                            </tr>
                                                                        </table>
                                                                    </td>
                                                                    <td style="font-size: 0; line-height: 0;"
                                                                        width="20">
                                                                    </td>
                                                                    <td width="260" valign="top">
                                                                        <table border="0" cellpadding="0"
                                                                            cellspacing="0" width="100%">
                                                                            <tr>
                                                                                <td
                                                                                    style="padding-left: 15px; padding-right: 15px;">
                                                                                    <img src="{{ asset('img/formations.jpg') }}"
                                                                                        alt="" width="100%"
                                                                                        height="150"
                                                                                        style="display: block;" />
                                                                                </td>
                                                                                <td style="color: #153643;">
                                                                                    <p class="card-text">
                                                                                        <a href=""
                                                                                            style="color:black;">Domaine
                                                                                            de formation
                                                                                        </a>
                                                                                    </p>
                                                                                    <p style="color: #253036;">Cloud
                                                                                        Computing</p>
                                                                                    <a
                                                                                        href="{{ route('root_formations') }}">
                                                                                        <button
                                                                                            class="btn btn-secondary"
                                                                                            style="padding: 3px; background-color: #05b17a; color:white;">En
                                                                                            savoir
                                                                                            plus</button>
                                                                                    </a>
                                                                                </td>
                                                                            </tr>
                                                                        </table>
                                                                    </td>
                                                                </tr>
                                                            </table>
                                                        </td>
                                                    </tr> --}}
                                                    {{-- bouton --}}
                                                    <tr>
                                                        <td align="center" style="padding-top: 50px;">
                                                            <a href="{{ route('root_index_session_ouverte') }}">
                                                                <button class="btn"
                                                                    style="padding: 10px 20px; background-color: black; color:white; font-size:18px;">Découvrez
                                                                    notre calendrier 2023</button>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>

                                        {{-- footer --}}
                                        <tr style="background-color: #253036">
                                            <td style="padding: 30px 30px 30px 30px;">
                                                <table border="0" cellpadding="0" cellspacing="0"
                                                    width="100%">
                                                    <tr #05b17a>
                                                        <td style="color: white; font-family: Arial, sans-serif; font-size: 14px;"
                                                            width="75%">&copy; {{ date('Y') }}
                                                            Copyright <a href="https://training.technodatasolutions.bj"
                                                                style="color: white;"><strong>TECHNODATA
                                                                    ACADEMIA</strong></a>. Tous droits réservés
                                                        <td align="right" width="25%">
                                                            <table border="0" cellpadding="0" cellspacing="0">
                                                                <tr>
                                                                    <td
                                                                        style="font-family: Arial, sans-serif; font-size: 12px; font-weight: bold;">
                                                                        <a href="#" style="color: #ffffff;">
                                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                                width="16" height="16"
                                                                                fill="currentColor"
                                                                                class="bi bi-twitter"
                                                                                viewBox="0 0 16 16">
                                                                                <path
                                                                                    d="M5.026 15c6.038 0 9.341-5.003 9.341-9.334 0-.14 0-.282-.006-.422A6.685 6.685 0 0 0 16 3.542a6.658 6.658 0 0 1-1.889.518 3.301 3.301 0 0 0 1.447-1.817 6.533 6.533 0 0 1-2.087.793A3.286 3.286 0 0 0 7.875 6.03a9.325 9.325 0 0 1-6.767-3.429 3.289 3.289 0 0 0 1.018 4.382A3.323 3.323 0 0 1 .64 6.575v.045a3.288 3.288 0 0 0 2.632 3.218 3.203 3.203 0 0 1-.865.115 3.23 3.23 0 0 1-.614-.057 3.283 3.283 0 0 0 3.067 2.277A6.588 6.588 0 0 1 .78 13.58a6.32 6.32 0 0 1-.78-.045A9.344 9.344 0 0 0 5.026 15z" />
                                                                            </svg>
                                                                        </a>
                                                                    </td>
                                                                    <td style="font-size: 0; line-height: 0;"
                                                                        width="20">&nbsp;</td>
                                                                    <td
                                                                        style="font-family: Arial, sans-serif; font-size: 12px; font-weight: bold;">
                                                                        <a href="https://www.facebook.com/technodataacadmia"
                                                                            style="color: #ffffff;">
                                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                                width="16" height="16"
                                                                                fill="currentColor"
                                                                                class="bi bi-facebook"
                                                                                viewBox="0 0 16 16">
                                                                                <path
                                                                                    d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951z" />
                                                                            </svg>
                                                                        </a>
                                                                    </td>
                                                                    <td style="font-size: 0; line-height: 0;"
                                                                        width="20">&nbsp;</td>
                                                                    <td
                                                                        style="font-family: Arial, sans-serif; font-size: 12px; font-weight: bold;">
                                                                        <a href="#" style="color: #ffffff;">
                                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                                width="16" height="16"
                                                                                fill="currentColor"
                                                                                class="bi bi-linkedin"
                                                                                viewBox="0 0 16 16">
                                                                                <path
                                                                                    d="M0 1.146C0 .513.526 0 1.175 0h13.65C15.474 0 16 .513 16 1.146v13.708c0 .633-.526 1.146-1.175 1.146H1.175C.526 16 0 15.487 0 14.854V1.146zm4.943 12.248V6.169H2.542v7.225h2.401zm-1.2-8.212c.837 0 1.358-.554 1.358-1.248-.015-.709-.52-1.248-1.342-1.248-.822 0-1.359.54-1.359 1.248 0 .694.521 1.248 1.327 1.248h.016zm4.908 8.212V9.359c0-.216.016-.432.08-.586.173-.431.568-.878 1.232-.878.869 0 1.216.662 1.216 1.634v3.865h2.401V9.25c0-2.22-1.184-3.252-2.764-3.252-1.274 0-1.845.7-2.165 1.193v.025h-.016a5.54 5.54 0 0 1 .016-.025V6.169h-2.4c.03.678 0 7.225 0 7.225h2.4z" />
                                                                            </svg>
                                                                        </a>
                                                                    </td>
                                                                </tr>
                                                            </table>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </td>
            </tr>
        </tbody>
    </table>
    {{-- </td>
    </tr>
    </table> --}}
</body>

</html>
