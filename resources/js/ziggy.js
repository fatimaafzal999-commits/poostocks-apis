const Ziggy = {"url":"http:\/\/localhost:8000","port":8000,"defaults":{},"routes":{"sanctum.csrf-cookie":{"uri":"sanctum\/csrf-cookie","methods":["GET","HEAD"]},"ignition.healthCheck":{"uri":"_ignition\/health-check","methods":["GET","HEAD"]},"ignition.executeSolution":{"uri":"_ignition\/execute-solution","methods":["POST"]},"ignition.updateConfig":{"uri":"_ignition\/update-config","methods":["POST"]},"posts.index":{"uri":"api\/posts","methods":["GET","HEAD"]},"posts.create":{"uri":"api\/posts\/create","methods":["GET","HEAD"]},"posts.store":{"uri":"api\/posts","methods":["POST"]},"posts.show":{"uri":"api\/posts\/{post}","methods":["GET","HEAD"]},"posts.edit":{"uri":"api\/posts\/{post}\/edit","methods":["GET","HEAD"]},"posts.update":{"uri":"api\/posts\/{post}","methods":["PUT","PATCH"]},"posts.destroy":{"uri":"api\/posts\/{post}","methods":["DELETE"]}}};

if (typeof window !== 'undefined' && typeof window.Ziggy !== 'undefined') {
    Object.assign(Ziggy.routes, window.Ziggy.routes);
}

export { Ziggy };
