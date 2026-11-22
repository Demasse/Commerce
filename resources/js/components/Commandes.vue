<script setup>
defineProps({
    orders: { type: Array, default: () => [] },
    routes: { type: Object, required: true }
});

const formatMoney = (amount) => Number(amount || 0).toLocaleString('fr-FR');

const formatDate = (dateStr) => {
    if (!dateStr) return '';
    return new Date(dateStr).toLocaleDateString('fr-FR', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
};
</script>

<template>
    <div class="bg-[#0b0f0e] text-gray-100 font-sans antialiased min-h-screen">
        <header
            class="h-20 bg-[#121816]/80 backdrop-blur-md border-b border-gray-800 px-6 md:px-12 flex justify-between items-center sticky top-0 z-10">
            <div class="flex items-center space-x-3">
                <div
                    class="w-9 h-9 rounded-xl bg-emerald-500/20 border border-emerald-500/30 flex items-center justify-center text-emerald-400 font-bold text-lg">
                    S
                </div>
                <span class="text-lg font-bold tracking-wide text-white">ShopStore</span>
            </div>

            <div class="flex items-center space-x-3">
                <a :href="routes.dashboard"
                    class="text-xs bg-white/10 hover:bg-white/20 text-gray-200 px-4 py-2 rounded-xl transition font-medium border border-white/10">
                    &larr; Tableau de bord
                </a>
                <a :href="routes.home"
                    class="text-xs bg-emerald-600 hover:bg-emerald-500 text-white px-4 py-2 rounded-xl transition font-semibold">
                    Boutique
                </a>
            </div>
        </header>

        <main class="max-w-4xl mx-auto p-6 md:p-10">
            <div class="bg-[#121816] border border-gray-800 rounded-2xl p-6 space-y-5 shadow-xl">
                <div class="flex justify-between items-center border-b border-gray-800 pb-4">
                    <div>
                        <h1 class="text-xl font-extrabold text-white">Mes Commandes</h1>
                        <p class="text-xs text-gray-400 mt-0.5">Historique complet de vos achats</p>
                    </div>
                    <span
                        class="text-xs text-emerald-400 bg-emerald-500/10 px-3 py-1 rounded-full font-semibold border border-emerald-500/20">
                        {{ orders.length }} commande(s)
                    </span>
                </div>

                <div v-if="orders.length === 0" class="py-14 flex flex-col items-center justify-center text-center">
                    <h4 class="text-base font-bold text-white">Aucune commande pour l'instant</h4>
                    <p class="text-sm text-gray-400 max-w-sm mt-1">
                        Prêt à faire de bonnes affaires sur notre catalogue ? Parcourez nos produits dès maintenant.
                    </p>
                    <a :href="routes.home"
                        class="mt-6 bg-emerald-600 hover:bg-emerald-500 text-white font-semibold px-6 py-2.5 rounded-xl transition shadow-lg text-sm">
                        Découvrir la boutique
                    </a>
                </div>

                <div v-else class="space-y-4">
                    <div v-for="order in orders" :key="order.id"
                        class="bg-[#0b0f0e] border border-gray-800 rounded-xl p-5 space-y-3">
                        <div class="flex flex-wrap justify-between items-center gap-2">
                            <div>
                                <span class="text-sm font-extrabold text-white">{{ order.reference }}</span>
                                <span class="text-xs text-gray-500 ml-2">{{ formatDate(order.created_at) }}</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <span
                                    class="text-xs font-semibold px-2.5 py-1 rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                    {{ order.status }}
                                </span>
                                <span class="text-sm font-extrabold text-emerald-400">
                                    {{ formatMoney(order.total_amount) }} XAF
                                </span>
                            </div>
                        </div>

                        <div class="border-t border-gray-800/80 pt-3 space-y-1.5 text-xs text-gray-400">
                            <div v-for="item in order.items" :key="item.id" class="flex justify-between">
                                <span>{{ item.product_name }} &times; {{ item.quantity }}</span>
                                <span class="text-gray-300 font-medium">{{ formatMoney(item.subtotal) }} XAF</span>
                            </div>
                        </div>

                        <div v-if="order.invoice" class="text-xs text-gray-400 pt-1">
                            Facture : <span class="text-white font-semibold">{{ order.invoice.invoice_number }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</template>
