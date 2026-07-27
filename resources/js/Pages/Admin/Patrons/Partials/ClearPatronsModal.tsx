import { useState } from "react";
import { router } from "@inertiajs/react";
import {
    Dialog,
    DialogContent,
    DialogHeader,
    DialogTitle,
    DialogFooter,
    DialogDescription,
} from "@/Components/ui/dialog";
import { Button } from "@/Components/ui/button";
import { Icon } from "@iconify/react";
import { toast } from "sonner";

export default function ClearPatronsModal() {
    const [isOpen, setIsOpen] = useState(false);
    const [isConfirming, setIsConfirming] = useState(false);

    const handleClear = () => {
        setIsConfirming(true);
        router.delete(route("patrons.clear"), {
            preserveScroll: true,
            onSuccess: () => {
                toast.success("Patron registry has been cleared.");
                setIsOpen(false);
                setIsConfirming(false);
            },
            onError: () => {
                toast.error("Failed to clear patron registry.");
                setIsConfirming(false);
            },
        });
    };

    return (
        <>
            <button
                onClick={() => setIsOpen(true)}
                className="inline-flex items-center justify-center h-10 px-4 w-full sm:w-auto text-xs font-bold transition-all bg-red-50 text-red-600 hover:bg-red-600 hover:text-white rounded-xl border border-red-200 shadow-sm group whitespace-nowrap"
            >
                <Icon
                    icon="solar:trash-bin-trash-bold-duotone"
                    className="w-4 h-4 mr-2 group-hover:-translate-y-0.5 transition-transform"
                />
                Clear List
            </button>

            <Dialog open={isOpen} onOpenChange={setIsOpen}>
                <DialogContent className="sm:max-w-md bg-white rounded-2xl border-red-100 shadow-xl shadow-stone-200/50">
                    <DialogHeader>
                        <DialogTitle className="text-xl font-black text-red-600 flex items-center gap-2">
                            <Icon
                                icon="solar:danger-triangle-bold-duotone"
                                className="w-6 h-6"
                            />
                            Confirm Clear Patrons
                        </DialogTitle>
                        <DialogDescription className="text-stone-500 font-medium pt-2">
                            Are you absolutely sure you want to clear the entire
                            Patron Registry? This action will permanently delete
                            all registered borrowers and cannot be undone.
                        </DialogDescription>
                    </DialogHeader>

                    <DialogFooter className="pt-4">
                        <Button
                            type="button"
                            variant="outline"
                            onClick={() => setIsOpen(false)}
                            className="rounded-xl"
                            disabled={isConfirming}
                        >
                            Cancel
                        </Button>
                        <Button
                            onClick={handleClear}
                            disabled={isConfirming}
                            className="bg-red-600 hover:bg-red-700 text-white rounded-xl"
                        >
                            {isConfirming ? "Clearing..." : "Yes, Clear Registry"}
                        </Button>
                    </DialogFooter>
                </DialogContent>
            </Dialog>
        </>
    );
}
