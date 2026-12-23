# Icon List: onderzoek naar stabiliteit

Datum: 2026-12-20. Status: **opgelost in 2.4.2** (2026-12-23), zie "Oplossing" hieronder.

## Melding

Na toevoegen van het Icon List CMS-block staan er vier voorbeelditems. Bij wijzigen van het eerste item verdwijnen soms de andere drie uit de storefront, terwijl het gewijzigde item zichtbaar blijft. De exacte gebruikershandeling is nog niet gereproduceerd.

## Aangetoond: editor en storefront kunnen een andere lijst tonen

De vier voorbeelden staan in `src/Resources/app/administration/src/module/sw-cms/elements/icon-list/index.js`, onder `defaultConfig.items.value`.

Shopware initialiseert slots in `vendor/shopware/administration/Resources/app/administration/src/module/sw-cms/service/cmsDataResolver.service.js`, functie `initSlotConfig`, met:

```js
slot.config = merge(cloneDeep(defaultConfig), slot.translated.config || {});
```

Deze merge vult arrays op index aan vanuit de defaults. Een opgeslagen lijst met maar één item kan daardoor in de editor opnieuw vier items bevatten. De storefront-template `src/Resources/views/storefront/element/cms-element-icon-list.html.twig` leest uitsluitend `config.items.value` en loopt alle aangeleverde items langs. Daar worden geen ongewijzigde items weggefilterd en worden de vier admin-defaults niet toegevoegd.

De geïnstalleerde Shopware-code in `SalesChannelCmsPageLoader::overrideArray` vervangt lijsten bij content-overrides als geheel; een override met één item kan dus de hele basislijst vervangen.

### Technische controle

Onderstaande kleine controle is uitgevoerd in de container, met de geïnstalleerde lodash-library van de administratie:

```js
const { merge, cloneDeep } = require(lodash);
const defaults = { items: { value: [
    { title: A }, { title: B }, { title: C }, { title: D },
] } };
const saved = { items: { value: [{ title: Gewijzigd }] } };
console.log(merge(cloneDeep(defaults), saved).items.value);
// Gewijzigd, B, C, D
```

Dit bewijst de afwijking bij een reeds verkorte configuratie. Het bewijst NIET dat het wijzigen van het eerste item die verkorting veroorzaakt. Die oorzaak moet nog worden vastgesteld. Dit is geen volledige browser- of opslagtest.

## Aanvullende aandachtspunten: nog niet als fout gereproduceerd

### Wijzigingsmeldingen van tekstvelden

In `src/Resources/app/administration/src/module/sw-cms/elements/icon-list/config/sw-cms-el-config-icon-list.html.twig` muteren tekstvelden via `v-model` direct het item en roepen zij `onItemChange` aan via `@change`. Selecties gebruiken `v-model:value` met `@update:value`.

Controleer of de gebruikte Shopware-inputcomponenten de verwachte events afgeven en of direct opslaan na typen betrouwbaar werkt. Een verschil in eventnamen is op zichzelf geen bewijs van gegevensverlies: `v-model` en de diepe watchers van Shopware kunnen wijzigingen al verwerken.

### Positie als Vue-key

De itemkaarten gebruiken `:key="index"`. Bij verplaatsen of verwijderen kan Vue dezelfde invoercomponent voor een ander item hergebruiken. Onderzoek of lokale input-/selectiestatus dan bij het verkeerde item terechtkomt. Er is nog geen concrete fout aangetoond; een stabiele itemidentiteit is een mogelijke oplossingsrichting.

## Vervolgonderzoek

1. Voeg een nieuw block toe en wijzig alleen de eerste titel. Bewaar zowel direct na typen als na verlaten van het veld; heropen vervolgens de editor en storefront.
2. Vergelijk per stap de volledige `items.value`: editorstate, save-request, opgeslagen configuratie en geladen storefrontconfiguratie. Bepaal precies waar vier items één item worden.
3. Test afzonderlijk in de Shopping Experiences-layout en via categorie-/product-/landingspagina-overrides. Controleer ook de actieve taal en vertaalfallback.
4. Test bewust inkorten naar één item en naar nul items. Controleer of heropenen ongewenst voorbeelditems terugbrengt.
5. Test toevoegen, verwijderen en herschikken met verschillende titels en iconen; controleer de koppeling tussen zichtbare invoer en opgeslagen item.
6. Als alle vier items in de storefront-HTML staan maar onzichtbaar zijn: onderzoek CSS en de optionele animatie afzonderlijk. De animatie zet zichtbaarheid op de lijstcontainer en is nog niet als oorzaak vastgesteld.

## Randvoorwaarden voor een latere oplossing

- Behoud de volledige bedoelde lijst bij wijzigen en opslaan van één item.
- Respecteer bewust verwijderde items en lege lijsten; vul deze niet blind met defaults aan.
- Houd editor, opslag en storefront consistent, inclusief overrides en vertalingen.
- Pas geen Shopware-vendorbestanden aan; zoek een oplossing binnen de plugin.
- Verifieer de bovenstaande scenario’s voordat de melding als opgelost wordt beschouwd.

## Vervolgonderzoek 2026-12-23: opslagroute uitgesloten

Gecontroleerd in Shopware 6.7.11.1:

- Opslaan van de layout (`sw-cms-detail`), overrides op content-pagina's (`sw-cms-form-sync`) en de changeset-generator versturen `items.value` altijd als complete lijst.
- `SalesChannelCmsPageLoader::overrideArray` vervangt lijsten in zijn geheel; template en animatie filteren geen items weg.

De opslag verkort de lijst dus niet. De afwijking ontstaat bij het laden in de editor: een opgeslagen kortere lijst (bijvoorbeeld na bewust verwijderen) wordt door de index-merge met de vier voorbeelditems aangevuld. De editor toont dan items die niet zijn opgeslagen en in de storefront ontbreken. Dat verklaart de melding.

## Oplossing (2.4.2)

De voorbeelditems zijn uit `defaultConfig` verwijderd: de lijst start leeg (`value: []`). Een lege standaardlijst kan bij de merge niets aanvullen, waardoor editor, opslag en storefront altijd dezelfde lijst tonen; verwijderde items en lege lijsten blijven weg.

Dit is doorgevoerd voor alle lijstelementen met voorbeelditems, zodat het systeem eenduidig is, in lijn met Common Slider, Custom Carousel en Custom Product Carousel:

- Icon List (`items`), Statistics (`items`), FAQ Harmonica (`faqs`), Harmonica List (`items`).
- Een leeg element toont in de editor een melding om items toe te voegen.
- Bestaande layouts veranderen niet in de storefront: hun items zijn opgeslagen. Alleen een eerder verkorte lijst toont in de editor nu de werkelijke inhoud, zonder voorbeelditems.

Niet gewijzigd: de positie als Vue-key en de `@change`-koppeling van tekstvelden. Daarvoor is geen fout aangetoond; `v-model` werkt het item al bij tijdens het typen.
