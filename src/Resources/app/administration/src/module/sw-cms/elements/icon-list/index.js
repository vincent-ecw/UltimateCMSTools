import './component';
import './config';
import './preview';

Shopware.Service('cmsService').registerCmsElement({
    name: 'icon-list',
    label: 'sw-cms.elements.ultimateCmsTools.iconList.label',
    component: 'sw-cms-el-icon-list',
    configComponent: 'sw-cms-el-config-icon-list',
    previewComponent: 'sw-cms-el-preview-icon-list',
    defaultConfig: {
        uctIntroText: { source: 'static', value: '' },
        uctOutroText: { source: 'static', value: '' },
        layout: {
            source: 'static',
            value: 'horizontal',
        },
        animation: {
            source: 'static',
            value: 'none',
        },
        items: {
            source: 'static',
            value: [],
        },
    },
});
