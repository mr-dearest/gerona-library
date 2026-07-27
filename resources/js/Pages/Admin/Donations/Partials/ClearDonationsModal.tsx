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

export default function ClearDonationsModal() {
    const [isOpen, setIsOpen] = useState(false);
    const [isConfirming, setIsConfirming] = useState(false);

    const handleClear = () => {
        setIsConfirming(true);
        router.delete(route("donations.clear"), {
            preserveScroll: true,
            onSuccess: () => {
                toast.success("Donations tracker has been cleared.");
                setIsOpen(false);
                setIsConfirming(false);
            },
            onError: () => {
                toast.error("Failed to clear donations tracker.");
                setIsConfirming(false);
            },
        });
    };

    return (
        <>
            <button
                onClick={() => setIsOpen(true)}
                className="inline-flex items-center justify-center px-4 py-2 text-xs font-bold transition-all bg-red-50 text-red-600 hover:bg-red-600 hover:text-white rounded-lg shadow-sm border border-red-200 group whitespace-nowrap"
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
                            Confirm Clear Donations
                        </DialogTitle>
                        <DialogDescription className="text-stone-500 font-medium pt-2">
                            Are you absolutely sure you want to clear the entire
                            Donations Tracker? This action will permanently delete
                            all recorded donation logs and cannot be undone.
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
                            {isConfirming ? "Clearing..." : "Yes, Clear Tracker"}
                        </Button>
                    </DialogFooter>
                </DialogContent>
            </Dialog>
        </>
    );
}
