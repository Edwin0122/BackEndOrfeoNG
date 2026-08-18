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
    <thead>
        <tr>
            <th>#</th>
            <?php foreach($pdf_data['titles'] as $key => $value) { ?>
                <th><?= $pdf_data['titles'][$key]['title']; ?></th>
            <?php } ?>
        </tr>
    </thead>
    <tbody>
        <?php foreach($pdf_data['data'] as $key => $value) { ?>
            <?php $item = $key + 1; ?>
            <tr>
                <td><?= $item ?></td>
                <?php foreach($pdf_data['titles'] as $key2 => $value2) { ?>
                    <td><?= $pdf_data['data'][$key][$pdf_data['titles'][$key2]['data']] ?? '' ?></td>
                <?php } ?>
            </tr>
        <?php } ?>
    </tbody>
</table>
