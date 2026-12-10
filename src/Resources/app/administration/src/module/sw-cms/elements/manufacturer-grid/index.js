import './component';
import './config';
import './preview';

Shopware.Service('cmsService').registerCmsElement({
    name: 'manufacturer-grid',
    label: 'sw-cms.elements.ultimateCmsTools.manufacturerGrid.label',
    component: 'sw-cms-el-manufacturer-grid',
    configComponent: 'sw-cms-el-config-manufacturer-grid',
    previewComponent: 'sw-cms-el-preview-manufacturer-grid',
    defaultConfig: {
        imageFit: { source: 'static', value: 'default' },
        imagePosition: { source: 'static', value: 'default' },
        imageRatio: { source: 'static', value: 'default' },
        descriptionLines: { source: 'static', value: 3 },
        theme: { source: 'static', value: 'classic' },
        uctIntroText: { source: 'static', value: '' },
        uctOutroText: { source: 'static', value: '' },
        sortBy: { source: 'static', value: 'alphabetical' },
        sorting: { source: 'static', value: 'ASC' },
        displayLogo: {
            source: 'static',
            value: true
        },
        displayTitle: {
            source: 'static',
            value: true
        },
        displayDescription: {
            source: 'static',
            value: true
        },
        columnsMobile: {
            source: 'static',
            value: '1'
        }
    }
});
