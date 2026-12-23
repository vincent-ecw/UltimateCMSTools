import './component';
import './config';
import './preview';

Shopware.Service('cmsService').registerCmsElement({
    name: 'faq-harmonica',
    label: 'sw-cms.elements.faqHarmonica.label',
    component: 'sw-cms-el-faq-harmonica',
    configComponent: 'sw-cms-el-config-faq-harmonica',
    previewComponent: 'sw-cms-el-preview-faq-harmonica',
    defaultConfig: {
        uctIntroText: { source: 'static', value: '' },
        uctOutroText: { source: 'static', value: '' },
        theme: {
            source: 'static',
            value: 'clean'
        },
        faqs: {
            source: 'static',
            value: [],
        }
    }
});
