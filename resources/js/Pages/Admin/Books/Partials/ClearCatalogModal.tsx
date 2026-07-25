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

export default function ClearCatalogModal() {
    const [isOpen, setIsOpen] = useState(false);
    const [isConfirming, setIsConfirming] = useState(false);

    const handleClear = () => {
        setIsConfirming(true);
        router.delete(route("books.clear"), {
            preserveScroll: true,
            onSuccess: () => {
                toast.success("Master Catalog has been cleared.");
                setIsOpen(false);
                setIsConfirming(false);
            },
            onError: () => {
                toast.error("Failed to clear catalog.");
                setIsConfirming(false);
            },
        });
    };

    return (
        <>
            <button
                onClick={() => setIsOpen(true)}
                className="flex-1 min-[480px]:flex-none flex items-center justify-center px-4 h-10 text-xs font-bold transition-all bg-red-50 text-red-600 hover:bg-red-600 hover:text-white rounded-xl border border-red-200 shadow-sm group whitespace-nowrap"
            >
                <Icon
                    icon="solar:trash-bin-trash-bold-duotone"
                    className="w-4 h-4 mr-2 group-hover:-translate-y-0.5 transition-transform"
                />
                Clear Catalog
            </button>

            <Dialog open={isOpen} onOpenChange={setIsOpen}>
                <DialogContent className="sm:max-w-md bg-white rounded-2xl border-red-100 shadow-xl shadow-stone-200/50">
                    <DialogHeader>
                        <DialogTitle className="text-xl font-black text-red-600 flex items-center gap-2">
                            <Icon
                                icon="solar:danger-triangle-bold-duotone"
                                className="w-6 h-6"
                            />
                            Confirm Deletion
                        </DialogTitle>
                        <DialogDescription className="text-stone-500 font-medium pt-2">
                            Are you absolutely sure you want to clear the Master
                            Catalog? This action will permanently delete all books
                            and all physical copies. This cannot be undone.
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
                            {isConfirming ? "Clearing..." : "Yes, Clear Catalog"}
                        </Button>
                    </DialogFooter>
                </DialogContent>
            </Dialog>
        </>
    );
}
