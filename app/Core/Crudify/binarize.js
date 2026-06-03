async function main() {
  const fs = require('fs')

  let controller_template = await fs.readFileSync('template/controller.php', 'utf8');
  let binarized_controller_template = JSON.stringify(Buffer.from(controller_template));
  await fs.writeFileSync('binarized_controller.json', binarized_controller_template, 'utf8');

  let model_template = await fs.readFileSync('template/model.php', 'utf8');
  let binarized_model_template = JSON.stringify(Buffer.from(model_template));
  await fs.writeFileSync('binarized_model.json', binarized_model_template, 'utf8');

  let postman_template = await fs.readFileSync('template/postman.json', 'utf8');
  let binarized_postman_template = JSON.stringify(Buffer.from(postman_template));
  await fs.writeFileSync('binarized_postman.json', binarized_postman_template, 'utf8');

  let crudify = await fs.readFileSync('crudify.js', 'utf8');
  crudify = crudify.replace(/^const default_binarized_controller = .*/gm, `const default_binarized_controller = ${binarized_controller_template}`);
  crudify = crudify.replace(/^const default_binarized_model = .*/gm, `const default_binarized_model = ${binarized_model_template}`);
  crudify = crudify.replace(/^const default_binarized_postman = .*/gm, `const default_binarized_postman = ${binarized_postman_template}`);

  console.log(crudify);

  let result = await fs.writeFileSync('crudify.js', crudify, 'utf8');

  console.log('Successfuly binarized data');
};

main();

// fs.readFile('template/controller.php', (err, data) => {
//   if (err) {
//     console.error('Error reading the file:', err);
//     return;
//   }

//   // Convert the file content to a binary buffer
//   const binaryData = Buffer.from(data);

//   fs.writeFile('binarized_controller.json', JSON.stringify(binaryData), 'utf8', (err) => {
//     if (err) {
//       console.error(`Error writing file: ${err}`);
//     } else {
//       console.log('File successfully written!');

//       // Read the contents
//       fs.readFile('crudify.js', 'utf8', (err, data) => {
//         if (err) {
//           console.error(err);
//           return;
//         }

//         // Define the pattern to match the structure
//         // const pattern = /const default_binarized_controller = JSON.parse\(`{"type":"Buffer","data":\[.*\]}/g;
//         const pattern = /^const default_binarized_controller = .*/gm;
//         // Replace all matched patterns
//         const updatedData = data.replace(pattern, `const default_binarized_controller = ${JSON.stringify(binaryData)}`);
//         console.log(updatedData)

//         // Write the updated content back to the file
//         fs.writeFile('crudify.js', updatedData, 'utf8', (err) => {
//           if (err) {
//             console.error(err);
//             return;
//           }

//           console.log('Replacement complete!');
//         });
//       });
//     }
//   });

//   console.log('Binary Data:', binaryData);
// });

// fs.readFile('template/model.php', (err, data) => {
//   if (err) {
//     console.error('Error reading the file:', err);
//     return;
//   }

//   // Convert the file content to a binary buffer
//   const binaryData = Buffer.from(data);

//   fs.writeFile('binarized_model.json', JSON.stringify(binaryData), 'utf8', (err) => {
//     if (err) {
//       console.error(`Error writing file: ${err}`);
//     } else {
//       // Read the contents
//       fs.readFile('crudify.js', 'utf8', (err, data) => {
//         if (err) {
//           console.error(err);
//           return;
//         }

//         // Define the pattern to match the structure
//         // const pattern = /const default_binarized_model = JSON.parse\(`{"type":"Buffer","data":\[.*\]}/g;
//         const pattern = /^const default_binarized_model = .*/gm;
//         // Replace all matched patterns
//         const updatedData = data.replace(pattern, `const default_binarized_model = ${JSON.stringify(binaryData)}`);
//         console.log(updatedData)

//         // Write the updated content back to the file
//         fs.writeFile('crudify.js', updatedData, 'utf8', (err) => {
//           if (err) {
//             console.error(err);
//             return;
//           }

//           console.log('Replacement complete!');
//         });
//       });

//       console.log('File successfully written!');
//     }
//   });

//   console.log('Binary Data:', binaryData);
// });

// fs.readFile('template/postman.json', (err, data) => {
//   if (err) {
//     console.error('Error reading the file:', err);
//     return;
//   }

//   // Convert the file content to a binary buffer
//   const binaryData = Buffer.from(data);

//   fs.writeFile('binarized_postman.json', JSON.stringify(binaryData), 'utf8', (err) => {
//     if (err) {
//       console.error(`Error writing file: ${err}`);
//     } else {
//       // Read the contents
//       fs.readFile('crudify.js', 'utf8', (err, data) => {
//         if (err) {
//           console.error(err);
//           return;
//         }

//         // Define the pattern to match the structure
//         // const pattern = /const default_binarized_postman = JSON.parse\(`{"type":"Buffer","data":\[.*\]}/g;
//         const pattern = /^const default_binarized_postman = .*/gm;
//         // Replace all matched patterns
//         const updatedData = data.replace(pattern, `const default_binarized_postman = ${JSON.stringify(binaryData)}`);
//         console.log(updatedData)

//         // Write the updated content back to the file
//         fs.writeFile('crudify.js', updatedData, 'utf8', (err) => {
//           if (err) {
//             console.error(err);
//             return;
//           }

//           console.log('Replacement complete!');
//         });
//       });

//       console.log('File successfully written!');
//     }
//   });

//   console.log('Binary Data:', binaryData);
// });