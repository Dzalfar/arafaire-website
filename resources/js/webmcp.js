/**
 * Register WebMCP tools for in-browser AI agents via navigator.modelContext.
 */
export function registerWebMcpTools() {
    if (
        typeof window === 'undefined' ||
        typeof navigator === 'undefined' ||
        !navigator.modelContext ||
        typeof navigator.modelContext.registerTool !== 'function'
    ) {
        return;
    }

    if (window.__arafaireWebMcpRegistered) {
        return;
    }
    window.__arafaireWebMcpRegistered = true;

    const getCsrfToken = () => {
        const meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.getAttribute('content') || '' : '';
    };

    try {
        navigator.modelContext.registerTool({
            name: 'submit_client_enquiry',
            description: 'Submit a recruitment enquiry to Arafaire Employment Agency Admin via WhatsApp.',
            inputSchema: {
                type: 'object',
                properties: {
                    name: {
                        type: 'string',
                        description: 'Full name of the employer or client',
                    },
                    phone: {
                        type: 'string',
                        description: 'WhatsApp or phone number (e.g. +6738927926)',
                    },
                    need_type: {
                        type: 'string',
                        description: 'Service needed (Domestic Helper, Elderly Care Assistant, Skilled & General Worker, Other)',
                    },
                    note: {
                        type: 'string',
                        description: 'Optional details about household or business requirements',
                    },
                },
                required: ['name', 'phone', 'need_type'],
            },
            execute: async (input) => {
                const response = await fetch('/enquiry', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken(),
                    },
                    body: JSON.stringify({
                        name: input?.name || '',
                        phone: input?.phone || '',
                        need_type: input?.need_type || 'Domestic Helper',
                        note: input?.note || '',
                    }),
                });
                const data = await response.json();
                return {
                    content: [{ type: 'text', text: JSON.stringify(data) }],
                };
            },
        });

        navigator.modelContext.registerTool({
            name: 'get_agency_contact',
            description: 'Get official contact details, office address, and licensing information for Arafaire Employment Agency.',
            inputSchema: {
                type: 'object',
                properties: {},
            },
            execute: async () => {
                return {
                    content: [
                        {
                            type: 'text',
                            text: JSON.stringify({
                                name: 'Arafaire Employment Agency',
                                license: 'PJB/LPA/2026/159',
                                phone: '+6738927926',
                                email: 'info@arafaire.com',
                                address: 'Unit No.9, Block A, 2nd Floor, Simpang 188, Jalan Babu Raja, Kiarong, Brunei-Muara BE1318, Brunei Darussalam',
                                enquiry_url: 'https://arafaire.com/enquiry',
                            }),
                        },
                    ],
                };
            },
        });

        navigator.modelContext.registerTool({
            name: 'list_available_jobs',
            description: 'Fetch the current list of open job categories managed by Arafaire Employment Agency.',
            inputSchema: {
                type: 'object',
                properties: {},
            },
            execute: async () => {
                const response = await fetch('/lowongan', {
                    headers: { Accept: 'text/markdown' },
                });
                const markdown = await response.text();
                return {
                    content: [{ type: 'text', text: markdown }],
                };
            },
        });
    } catch (e) {
        // Ignore registration errors in unsupported or restricted contexts.
    }
}
