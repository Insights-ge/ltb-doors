import { doorHeight, doorWidth } from './sliding-door-state.js';

/** Resolve current catalog labels at review time; never trust saved display names. */
export function summarizeConfiguration(config, catalog, metadata) {
    if (!config) return null;
    const model = catalog.models?.find((item) => item.id === config.modelId);
    const variant = model?.variants.find((item) => item.id === config.variantId);
    const width = doorWidth(config.openingWidth, config.doorCount, variant);
    const height = doorHeight(config.openingHeight, variant);
    return {
        doorCount: config.doorCount, openingWidth: config.openingWidth, openingHeight: config.openingHeight,
        doorWidth: width,
        doorHeight: height,
        infillCutSize: model?.partitionCount === 0 ? infillCutSize(width, height, variant) : null,
        modelName: model?.name ?? '', variantName: variant?.name ?? '',
        frameDesignCode: variant?.frameDesignCode ?? '',
        colorLabel: metadata.frameColors?.find((color) => color.color === variant?.color)?.label ?? '',
        partitionCount: model?.partitionCount ?? null, infillsPerDoor: config.infillWeights.length, softClose: Boolean(config.softClose),
        components: (variant?.components ?? []).filter(component => component.type !== 'partition' || config.infillWeights.length > 1).map(component => ({
            id:component.id, type:component.type, code:component.code, description:component.description,
            colorLabel:metadata.frameColors?.find(color => color.color===component.color)?.label ?? '',
        })),
        doors: Array.from({length:config.doorCount ?? 0}, (_,index) => ({
            index, id: config.doorIds?.[index] ?? index,
            infills: config.infillWeights.map((_,infillIndex) => ({
                index: infillIndex, id: config.infillInstanceIdsByDoor?.[index]?.[infillIndex] ?? infillIndex,
                infill: catalog.infills?.find((infill) => infill.id === config.infillIdsByDoor?.[index]?.[infillIndex]) ?? null,
            })),
        })),
    };
}

function infillCutSize(doorWidth, doorHeight, variant) {
    if (doorWidth === null || doorHeight === null || variant?.infillWidthDeductionCoefficient == null || variant.infillHeightDeduction == null) {
        return null;
    }

    const width = Math.round((doorWidth - 2 * variant.infillWidthDeductionCoefficient - 2) * 100) / 100;
    const height = doorHeight - variant.infillHeightDeduction;
    return width > 0 && height > 0 ? { width, height } : null;
}
