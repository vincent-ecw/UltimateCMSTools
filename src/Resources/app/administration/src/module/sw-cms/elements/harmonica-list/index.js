import './component';
import './config';
import './preview';

Shopware.Service('cmsService').registerCmsElement({
    name: 'harmonica-list',
    label: 'sw-cms.elements.harmonicaList.label',
    component: 'sw-cms-el-harmonica-list',
    configComponent: 'sw-cms-el-config-harmonica-list',
    previewComponent: 'sw-cms-el-preview-harmonica-list',
    defaultConfig: {
        uctIntroText: { source: 'static', value: '' },
        uctOutroText: { source: 'static', value: '' },
        theme: {
            source: 'static',
            value: 'clean'
        },
        items: {
            source: 'static',
            value: [],
        }
    }
});
