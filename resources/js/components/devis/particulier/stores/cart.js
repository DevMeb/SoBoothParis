import { defineStore } from 'pinia';
import { ref, computed } from 'vue';

export const useCartStore = defineStore('cart', () => {
    // State
    const cart = ref([]);

    // Utilitaires communs pour éviter les répétitions
    const findCurrentBorneInCart = () => {
        const currentBorne = getCurrentBorne.value;
        if (!currentBorne) return null;
        return cart.value.find(borneCart => borneCart.borne.name === currentBorne.name);
    };

    const isQuantityOption = (option) => {
        return ['Horaire Supplémentaire', 'Temps d\'inactivité'].includes(option.name);
    };

    // Getters
    const getCurrentBorne = computed(() => {
        return cart.value.length > 0 ? cart.value[cart.value.length - 1].borne : null;
    });

    const getCurrentFormule = computed(() => {
        return cart.value.length > 0 ? cart.value[cart.value.length - 1].formule : null;
    });

    const calculTotalPrice = computed(() => {
        return cart.value.reduce((total, borneCart) => {
            total += borneCart.formule.price;
            total += borneCart.options.reduce((optTotal, option) => {
                return optTotal + option.price * (option.quantity || 1);
            }, 0);
            total += borneCart.packs.reduce((packTotal, pack) => packTotal + pack.price, 0);
            return total;
        }, 0);
    });

    // Actions
    const addBorne = (newBorne) => {
        cart.value.push(newBorne);
    };

    const isPackInCart = (pack) => {
        const borneInCart = findCurrentBorneInCart();
        return borneInCart?.packs.some(p => p.name === pack.name) || false;
    };

    const isOptionInCart = (option) => {
        const borneInCart = findCurrentBorneInCart();
        return borneInCart?.options.some(opt => opt.name === option.name) || false;
    };

    const toggleOption = (option, quantity = 1) => {
        const borneInCart = findCurrentBorneInCart();
        if (!borneInCart) return;

        const optionIndex = borneInCart.options.findIndex(opt => opt.name === option.name);
        if (optionIndex === -1) {
            borneInCart.options.push({ ...option, quantity });
        } else {
            borneInCart.options.splice(optionIndex, 1);
        }
    };

    const removeOption = (borneName, option) => {
        const borneInCart = cart.value.find(borneCart => borneCart.borne.name === borneName);
        if (!borneInCart) return;

        const optionIndex = borneInCart.options.findIndex(opt => opt.name === option.name);
        if (optionIndex !== -1) {
            borneInCart.options.splice(optionIndex, 1);
        }
    };

    const togglePack = (pack) => {
        const borneInCart = findCurrentBorneInCart();
        if (!borneInCart) return;

        const packIndex = borneInCart.packs.findIndex(p => p.name === pack.name);
        if (packIndex === -1) {
            // Supprimer les options du panier qui sont dans le pack
            pack.options.forEach(packOptionName => {
                const optionIndex = borneInCart.options.findIndex(opt => opt.name === packOptionName);
                if (optionIndex !== -1) {
                    borneInCart.options.splice(optionIndex, 1);
                }
            });
            borneInCart.packs.push({
                ...pack,
                isOpen: true, // Assurez-vous que le pack est ouvert lorsqu'il est ajouté
            });
        } else {
            borneInCart.packs.splice(packIndex, 1);
        }
    };

    const togglePackOptions = (borneName, packIndex) => {
        const borneInCart = cart.value.find(borneCart => borneCart.borne.name === borneName);
        if (borneInCart) {
            borneInCart.packs[packIndex].isOpen = !borneInCart.packs[packIndex].isOpen;
        }
    };

    const removePackFromBorne = (borneName, pack) => {
        const borneInCart = cart.value.find(borneCart => borneCart.borne.name === borneName);
        if (!borneInCart) return;

        const packIndex = borneInCart.packs.findIndex(p => p.name === pack.name);
        if (packIndex !== -1) {
            borneInCart.packs.splice(packIndex, 1);
        }
    };

    const getPackNameForOption = (option) => {
        const borneInCart = findCurrentBorneInCart();
        if (!borneInCart) return null;

        const packFound = borneInCart.packs.find(pack => pack.options.includes(option.name));
        return packFound ? packFound.name : null;
    };

    // Gestion des quantités
    const optionQuantities = ref({});

    const incrementOptionQuantity = (option) => {
        const borneInCart = findCurrentBorneInCart();
        if (!borneInCart || !isQuantityOption(option)) return;

        optionQuantities.value[option.name] = (optionQuantities.value[option.name] || 1) + 1;

        const optionInCart = borneInCart.options.find(opt => opt.name === option.name);
        if (!optionInCart) {
            borneInCart.options.push({ ...option, quantity: optionQuantities.value[option.name] });
        } else {
            optionInCart.quantity = optionQuantities.value[option.name];
        }
    };

    const decrementOptionQuantity = (option) => {
        if (!isQuantityOption(option)) return;

        const currentQuantity = optionQuantities.value[option.name] || 1;
        if (currentQuantity > 1) {
            optionQuantities.value[option.name] = currentQuantity - 1;

            const borneInCart = findCurrentBorneInCart();
            const optionInCart = borneInCart?.options.find(opt => opt.name === option.name);
            if (optionInCart) {
                optionInCart.quantity = optionQuantities.value[option.name];
            }
        }
    };

    const getOptionQuantity = (option) => {
        const borneInCart = findCurrentBorneInCart();
        const optionInCart = borneInCart?.options.find(opt => opt.name === option.name);
        return optionInCart?.quantity || 1;
    };

    return {
        cart,
        getCurrentBorne,
        getCurrentFormule,
        addBorne,
        calculTotalPrice,
        isPackInCart,
        isOptionInCart,
        toggleOption,
        removeOption,
        togglePack,
        togglePackOptions,
        removePackFromBorne,
        getPackNameForOption,
        incrementOptionQuantity,
        decrementOptionQuantity,
        getOptionQuantity,
    };
});
