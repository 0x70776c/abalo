<template>
    <div class="main-container" style="margin-top: 2rem;">
        <h1 style="margin-bottom: 2rem;">Admin Dashboard</h1>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            
            <!-- Toast Tester -->
            <div class="card">
                <div class="card__header">
                    <h3>UI Test: Toasts</h3>
                </div>
                <div class="card__body" style="display: flex; flex-direction: column; gap: 1rem;">
                    <p style="color: var(--secondary-color); margin-bottom: 1rem;">Teste hier das Aussehen der verschiedenen System-Benachrichtigungen.</p>
                    
                    <button @click="showToast('success')" class="btn" style="background: #28a745; color: white;">Success Toast</button>
                    <button @click="showToast('error')" class="btn" style="background: #dc3545; color: white;">Error Toast</button>
                    <button @click="showToast('info')" class="btn btn--primary">Info Toast</button>
                </div>
            </div>

            <!-- Maintenance Mode -->
            <div class="card">
                <div class="card__header">
                    <h3>System Status</h3>
                </div>
                <div class="card__body">
                    <p style="color: var(--secondary-color); margin-bottom: 1.5rem;">Schalte die Website in den Wartungsmodus. Besucher sehen dann eine "Wir sind gleich zurück"-Seite.</p>
                    
                    <button @click="toggleMaintenance" class="btn" :class="maintenanceActive ? 'btn--primary' : 'btn--danger'" style="width: 100%;">
                        {{ maintenanceActive ? 'Wartungsmodus beenden' : 'Wartungsmodus aktivieren' }}
                    </button>
                </div>
            </div>

        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { useToast } from 'primevue/usetoast';
import axios from 'axios';

const toast = useToast();
const maintenanceActive = ref(false);

const showToast = (severity) => {
    let summary = '';
    let detail = '';
    
    if (severity === 'success') {
        summary = 'Erfolgreich!';
        detail = 'Die Aktion wurde erfolgreich durchgeführt.';
    } else if (severity === 'error') {
        summary = 'Fehler aufgetreten';
        detail = 'Kritischer Fehler (500) - Verbindung abgebrochen.';
    } else {
        summary = 'Information';
        detail = 'Dies ist ein neuer Systemhinweis.';
    }

    toast.add({ severity: severity, summary: summary, detail: detail, life: 3000 });
};

const toggleMaintenance = async () => {
    try {
        await axios.get('/admin/trigger-maintenance');
        maintenanceActive.value = !maintenanceActive.value;
        if (maintenanceActive.value) {
            toast.add({ severity: 'error', summary: 'Wartungsmodus', detail: 'Wartungsmodus-Event wurde gesendet.', life: 3000 });
        } else {
            toast.add({ severity: 'success', summary: 'System Online', detail: 'Wartungsmodus wurde beendet (Dummy).', life: 3000 });
        }
    } catch (error) {
        console.error("Fehler beim Senden des Wartungsmodus-Events", error);
        toast.add({ severity: 'error', summary: 'Fehler', detail: 'Konnte API nicht erreichen.', life: 3000 });
    }
};
</script>
