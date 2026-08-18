<?php
/**
 * Que es este módulo o Archivo
 *
 * Descripcion Larga
 *
 * @category     Gestion Documental
 * @package      Orfeo Cisc Sas 
 * @subpackage   XXXX 
 * @author       CISC SAS (https://ciscsas.com/)
 * @since        Archivo disponible desde la version 1.0.0
 */
?>
<table class="table table-bordered">
  <tbody>

    <tr>
        <td rowspan="6" style="text-align: center; vertical-align: middle;">
            <img 
                src="<?= Yii::getAlias('@api/web/img/logoEntidad.png') ?>" 
                height="60"
                style="display: block; margin: 20px auto;"
            >
        </td>    
    </tr>

    <tr>
        <td colspan="4"> <b>  <?= $configNombreCliente; ?>  </b> </td>
    </tr>

    <tr>
        <td colspan="2"> <b> <?=  Yii::t('app', 'MsjDistriEnvioPdf')['NIT']; ?>  </b>  </td>
        <td colspan="2"> <?= $configNitCliente; ?> </td>
    </tr>

    <tr>
        <td colspan="2"> <b> <?=  Yii::t('app', 'MsjDistriEnvioPdf')['NOMBRE_FORMATO']; ?>  </b> </td>
        <td colspan="2"> <?=  Yii::t('app', 'formatoCorrespondencia'); ?>  </td> 
    </tr>

    <tr>
        <td colspan="2"> <b>  <?=  Yii::t('app', 'MsjDistriEnvioPdf')['USUARIO_RESPONSABLE']; ?> </b> </td>
        <td colspan="2"> <b>  <?=  Yii::t('app', 'MsjDistriEnvioPdf')['FIRMA_MENSAJERO']; ?>    </b> </td>
    </tr>

    <tr>
        <td colspan="2"> <?= $userAuth ?>      </td>
        <td colspan="2">                       </td>
    </tr>
  </tbody>

</table>

<table class="table table-bordered">
    <thead>
        <tr>
            <th> <?=  Yii::t('app', 'MsjDistriEnvioPdf')['No']; ?></th>
            <th> <?=  Yii::t('app', 'MsjDistriEnvioPdf')['RADICADO']; ?></th>
            <th> <?=  Yii::t('app', 'MsjDistriEnvioPdf')['FECHA RADICADO']; ?></th>
            <th> <?=  Yii::t('app', 'MsjDistriEnvioPdf')['DESTINA_RESPO']; ?> </th>
            <th> <?=  Yii::t('app', 'MsjDistriEnvioPdf')['DIRECCION']; ?></th>
            <th> <?= Yii::t('app', 'MsjDistriEnvioPdf')['MUNICIPIO']; ?> </th>
            <!-- <th> <? // Yii::t('app', 'MsjDistriEnvioPdf')['ORIGEN']; ?> </th>
            <th> <? // Yii::t('app', 'MsjDistriEnvioPdf')['FIRMA']; ?> </th>-->
            <th> <?=  Yii::t('app', 'MsjDistriEnvioPdf')['FECHA DE RECIBIDO']; ?> </th>
            <th> <?=  Yii::t('app', 'MsjDistriEnvioPdf')['NO_GUIA']; ?> </th>

        </tr>
    </thead>

    <tbody>

        <?php foreach($pdf_data as $key => $value){  ?>

            <tr>
                <th> <?=  $value['NO'];                ?> </th>
                <th> <?=  $value['RADICADO'];          ?> </th>
                <th> <?=  $value['FECHA_RADICADO'];    ?> </th>
                <th> <?=  $value['DESTINA_RESPO'];     ?> </th>
                <th> <?=  $value['DIRECCION'];         ?> </th>
                <th> <?=  $value['MUNICIPIO'];            ?> </th>
                <!-- <th> <? // $value['ORIGEN'];            ?> </th>
                <th> <? // $value['FIRMA']."<br> _______________________";             ?> </th>-->
                <th> <?=  $value['FECHA_DE_RECIBIDO']; ?> </th>
                <th> <?=  $value['NO_GUIA'];           ?> </th>
            </tr>

        <?php } ?> 

    </tbody>

</table>
