const fs = require('fs');

function extractDataFromMysql(sqlStatement) {
  // const filePath = 'inpatient.sql';
  const regex = /CREATE TABLE `(\w+)` \(([\s\S]*?)\);/;

  const matches = sqlStatement.match(regex);

  if (matches && matches.length === 3) {
    const tableName = matches[1];
    const fieldsText = matches[2];
    const fieldArray = [];
    let primaryKey = null;
    let autoIncrementField = null;

    // Split the fields by comma and trim whitespace
    const fields = fieldsText.split(',\n').map((field) => field.trim());
    fields.forEach((field) => {
      const fieldRegex = /`(\w+)` (\w+(?:\([\w\d,']+\))?)(?: (.*))?/;
      const fieldMatches = field.match(fieldRegex);

      if (fieldMatches && fieldMatches.length >= 3) {
        const fieldName = fieldMatches[1];
        const fieldType = fieldMatches[2];
        const fieldDefault = fieldMatches[3] || null;

        fieldArray.push({
          name: fieldName,
          type: fieldType,
          default: fieldDefault,
        });

        // if (field.toLowerCase().includes('primary key')) {
        //   primaryKey = fieldName;
        // }

        // if (field.toLowerCase().includes('auto_increment')) {
        //   autoIncrementField = fieldName;
        // }
      }
    });

    const result = {
      tableName: tableName,
      fields: fieldArray,
      primaryKey: primaryKey,
      autoIncrementField: autoIncrementField,
    };

    return result;
  }

  return null; // Return null if the input doesn't match the expected format
}

// (async function() {
//   const filePath = 'inpatient.sql';
//   let data = fs.readFileSync(filePath, 'utf8');
//   const result = extractDataFromMysql(data);
//   console.log(result);

// })()

module.exports = extractDataFromMysql;