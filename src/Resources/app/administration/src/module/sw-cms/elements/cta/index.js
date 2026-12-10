import './component';
import './config';
import './preview';

Shopware.Service('cmsService').registerCmsElement({
    name: 'cta',
    label: 'sw-cms.elements.ultimateCmsTools.cta.label',
    component: 'sw-cms-el-cta',
    configComponent: 'sw-cms-el-config-cta',
    previewComponent: 'sw-cms-el-preview-cta',
    defaultConfig: {
        imageFit: { source: 'static', value: 'default' },
        imagePosition: { source: 'static', value: 'default' },
        uctIntroText: { source: 'static', value: '' },
        uctOutroText: { source: 'static', value: '' },
        title: {
            source: 'static',
            value: ''
        },
        subtitle: {
            source: 'static',
            value: ''
        },
        buttonText: {
            source: 'static',
            value: ''
        },
        buttonUrl: {
            source: 'static',
            value: ''
        },
        buttonTarget: {
            source: 'static',
            value: '_self'
        },
        buttonVariant: {
            source: 'static',
            value: 'primary'
        },
        buttonSecondaryText: {
            source: 'static',
            value: ''
        },
        buttonSecondaryUrl: {
            source: 'static',
            value: ''
        },
        buttonSecondaryTarget: {
            source: 'static',
            value: '_self'
        },
        buttonSecondaryVariant: {
            source: 'static',
            value: 'secondary'
        },
        backgroundImage: {
            source: 'static',
            value: null,
            entity: 'media'
        },
        layout: {
            source: 'static',
            value: 'vertical-inline'
        },
        style: {
            source: 'static',
            value: 'split-minimal'
        },
        textColor: {
            source: 'static',
            value: 'dark'
        },
        minHeight: {
            source: 'static',
            value: ''
        }
    }
});
