ol.proj.proj4.register(proj4);
//ol.proj.get("EPSG:4326").setExtent([110.034892, -6.995435, 110.133666, -6.942018]);
var wms_layers = [];


        var lyr_OpenStreetMap_0 = new ol.layer.Tile({
            'title': 'OpenStreetMap',
            'opacity': 1.000000,
            
            
            source: new ol.source.XYZ({
            attributions: ' ',
                url: 'https://tile.openstreetmap.org/{z}/{x}/{y}.png'
            })
        });
var format_PersebaranKuliner_1 = new ol.format.GeoJSON();
var features_PersebaranKuliner_1 = format_PersebaranKuliner_1.readFeatures(json_PersebaranKuliner_1, 
            {dataProjection: 'EPSG:4326', featureProjection: 'EPSG:4326'});
var jsonSource_PersebaranKuliner_1 = new ol.source.Vector({
    attributions: ' ',
});
jsonSource_PersebaranKuliner_1.addFeatures(features_PersebaranKuliner_1);
var lyr_PersebaranKuliner_1 = new ol.layer.Vector({
                declutter: false,
                source:jsonSource_PersebaranKuliner_1, 
                style: style_PersebaranKuliner_1,
                popuplayertitle: 'PersebaranKuliner',
                interactive: true,
    title: 'PersebaranKuliner<br />\
    <img src="styles/legend/PersebaranKuliner_1_0.png" /> 1<br />\
    <img src="styles/legend/PersebaranKuliner_1_1.png" /> 2<br />\
    <img src="styles/legend/PersebaranKuliner_1_2.png" /> <br />' });

lyr_OpenStreetMap_0.setVisible(true);lyr_PersebaranKuliner_1.setVisible(true);
var layersList = [lyr_OpenStreetMap_0,lyr_PersebaranKuliner_1];
lyr_PersebaranKuliner_1.set('fieldAliases', {'id': 'id', 'Desa': 'Desa', 'Kuliner': 'Kuliner', 'layer': 'layer', 'path': 'path', });
lyr_PersebaranKuliner_1.set('fieldImages', {'id': 'TextEdit', 'Desa': 'TextEdit', 'Kuliner': 'TextEdit', 'layer': 'TextEdit', 'path': 'TextEdit', });
lyr_PersebaranKuliner_1.set('fieldLabels', {'id': 'no label', 'Desa': 'inline label - always visible', 'Kuliner': 'inline label - always visible', 'layer': 'inline label - always visible', 'path': 'no label', });
lyr_PersebaranKuliner_1.on('precompose', function(evt) {
    evt.context.globalCompositeOperation = 'normal';
});