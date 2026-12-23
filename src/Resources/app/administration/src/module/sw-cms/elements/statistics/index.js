import './component';
import './config';
import './preview';

Shopware.Service('cmsService').registerCmsElement({
    name: 'statistics',
    label: 'sw-cms.elements.ultimateCmsTools.statistics.label',
    component: 'sw-cms-el-statistics',
    configComponent: 'sw-cms-el-config-statistics',
    previewComponent: 'sw-cms-el-preview-statistics',
    defaultConfig: {
        uctIntroText: { source: 'static', value: '' },
        uctOutroText: { source: 'static', value: '' },
        theme: {
            source: 'static',
            value: 'boxed',
        },
        introText: {
            source: 'static',
            value: 'We cut through complexity, empowering businesses to challenge the status quo, create unlimited opportunities – and change the world.',
        },
        columns: {
            source: 'static',
            value: '3',
        },
        items: {
            source: 'static',
            value: [],
        },
    },
});
