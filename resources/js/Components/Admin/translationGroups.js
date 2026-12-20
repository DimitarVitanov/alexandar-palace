// Friendly names for the vue-i18n message groups (resources/js/i18n/messages.js).
export const TRANSLATION_GROUP_LABELS = {
    nav: 'Navigation menu',
    footer: 'Footer',
    home: 'Homepage',
    about: 'About page',
    restaurant: 'Restaurant',
    tennisRestaurant: 'Tennis restaurant',
    contact: 'Contact page',
    congress: 'Congress center',
    celebrations: 'Celebrations',
    activities: 'Activities (sport & spa)',
    admin: 'Admin panel',
};

export const groupLabel = (group) => TRANSLATION_GROUP_LABELS[group] || group;
